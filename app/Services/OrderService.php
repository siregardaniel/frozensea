<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    /**
     * Memproses checkout dalam satu transaksi database dengan lockForUpdate()
     * agar stok tidak pernah bernilai negatif walau ada checkout bersamaan (BR-06, BR-16, BR-17, BR-18).
     */
    public function checkout(User $user, array $recipientData): Order
    {
        return DB::transaction(function () use ($user, $recipientData) {
            $cart = Cart::where('user_id', $user->id)
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw new RuntimeException('Keranjang Anda masih kosong.');
            }

            $productIds = $cart->items->pluck('product_id')->sort()->values()->all();

            // Lock baris produk secara berurutan berdasarkan ID untuk menghindari deadlock
            $products = Product::withTrashed()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if (! $product || $product->trashed()) {
                    throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia. Silakan hapus produk tersebut terlebih dahulu.');
                }

                if ($product->status !== 'Aktif') {
                    throw new RuntimeException("Produk \"{$product->name}\" sedang tidak aktif. Silakan hapus dari keranjang terlebih dahulu.");
                }

                if ($product->stock <= 0) {
                    throw new RuntimeException("Stok produk \"{$product->name}\" sudah habis.");
                }

                if ($cartItem->quantity > $product->stock) {
                    throw new RuntimeException("Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock} {$product->unit}, diminta {$cartItem->quantity}).");
                }

                $price = (int) $product->price; // Selalu gunakan harga terkini (BR-16)
                $quantity = (int) $cartItem->quantity;
                $subtotal = $price * $quantity;
                $totalAmount += $subtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'product_name' => $product->name, // Snapshot nama (BR-17)
                    'quantity' => $quantity,
                    'price' => $price, // Snapshot harga (BR-17)
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'order_date' => now(),
                'recipient_name' => $recipientData['recipient_name'],
                'recipient_phone' => $recipientData['recipient_phone'],
                'shipping_address' => $recipientData['shipping_address'],
                'total_amount' => $totalAmount, // Tanpa ongkos kirim (BR-18)
                'status' => Order::STATUS_PENDING_PAYMENT,
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Kurangi stok secara atomik saat pesanan dikonfirmasi (BR-06)
                $item['product']->decrement('stock', $item['quantity']);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $recipientData['payment_method'],
                'amount' => $totalAmount,
                'status' => Payment::STATUS_PENDING_PAYMENT,
            ]);

            // Kosongkan keranjang
            $cart->items()->delete();

            return $order->load(['items', 'payment']);
        });
    }

    /**
     * Unggah atau unggah ulang bukti pembayaran ke disk privat.
     * Sinkronisasi status: pesanan & pembayaran menjadi Menunggu Verifikasi.
     */
    public function uploadPaymentProof(Order $order, UploadedFile $file): Order
    {
        return DB::transaction(function () use ($order, $file) {
            $lockedOrder = Order::where('id', $order->id)
                ->with('payment')
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedOrder->canUploadProof()) {
                throw new RuntimeException('Bukti pembayaran tidak dapat diunggah untuk status pesanan saat ini.');
            }

            $payment = $lockedOrder->payment;
            $oldProof = $payment->proof;

            $filename = 'proof_' . $lockedOrder->id . '_' . now()->format('YmdHis') . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
            $path = $file->storeAs('payment_proofs', $filename, 'private');

            $payment->update([
                'proof' => $path,
                'status' => Payment::STATUS_PENDING_VERIFICATION,
                'rejection_reason' => null,
            ]);

            $lockedOrder->update([
                'status' => Order::STATUS_PENDING_VERIFICATION,
            ]);

            // Hapus bukti lama bila tidak direferensikan baris lain
            if ($oldProof && $oldProof !== $path) {
                $stillUsed = Payment::where('proof', $oldProof)->where('id', '!=', $payment->id)->exists();
                if (! $stillUsed && Storage::disk('private')->exists($oldProof)) {
                    Storage::disk('private')->delete($oldProof);
                }
            }

            return $lockedOrder->fresh(['items', 'payment']);
        });
    }

    /**
     * Admin menerima pembayaran:
     * Pembayaran -> Terverifikasi (paid_at diisi), Pesanan -> Diproses.
     */
    public function approvePayment(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::where('id', $order->id)
                ->with('payment')
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PENDING_VERIFICATION
                || ! $lockedOrder->payment
                || $lockedOrder->payment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw new RuntimeException('Hanya pesanan dengan status Menunggu Verifikasi yang dapat diterima pembayarannya.');
            }

            $lockedOrder->payment->update([
                'status' => Payment::STATUS_VERIFIED,
                'paid_at' => now(),
                'rejection_reason' => null,
            ]);

            $lockedOrder->update([
                'status' => Order::STATUS_PROCESSING,
            ]);

            return $lockedOrder->fresh(['items', 'payment']);
        });
    }

    /**
     * Admin menolak pembayaran (alasan wajib):
     * Pembayaran -> Ditolak, Pesanan -> Menunggu Pembayaran (customer dapat unggah ulang).
     */
    public function rejectPayment(Order $order, string $reason): Order
    {
        return DB::transaction(function () use ($order, $reason) {
            $lockedOrder = Order::where('id', $order->id)
                ->with('payment')
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PENDING_VERIFICATION
                || ! $lockedOrder->payment
                || $lockedOrder->payment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw new RuntimeException('Hanya pembayaran yang berstatus Menunggu Verifikasi yang dapat ditolak.');
            }

            $lockedOrder->payment->update([
                'status' => Payment::STATUS_REJECTED,
                'rejection_reason' => trim($reason),
            ]);

            $lockedOrder->update([
                'status' => Order::STATUS_PENDING_PAYMENT,
            ]);

            return $lockedOrder->fresh(['items', 'payment']);
        });
    }

    /**
     * Admin memproses urutan status pesanan: Diproses -> Dikirim -> Selesai.
     * Tidak dapat dilompati atau dimundurkan (BR-07).
     */
    public function advanceOrderStatus(Order $order, string $targetStatus): Order
    {
        return DB::transaction(function () use ($order, $targetStatus) {
            $lockedOrder = Order::where('id', $order->id)
                ->with('payment')
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedOrder->payment || $lockedOrder->payment->status !== Payment::STATUS_VERIFIED) {
                throw new RuntimeException('Pesanan hanya dapat diproses setelah pembayaran Terverifikasi.');
            }

            $expectedNext = $lockedOrder->nextAllowedProcessStatus();

            if ($expectedNext === null || $expectedNext !== $targetStatus) {
                throw new RuntimeException("Perubahan status dari \"{$lockedOrder->status}\" ke \"{$targetStatus}\" tidak diizinkan.");
            }

            $lockedOrder->update([
                'status' => $targetStatus,
            ]);

            return $lockedOrder->fresh(['items', 'payment']);
        });
    }

    /**
     * Membatalkan pesanan (hanya saat Menunggu Pembayaran).
     * Stok dikembalikan TEPAT SATU KALI menggunakan lockForUpdate & cek cancelled_at (BR-13, BR-15).
     * Status pembayaran TIDAK berubah sesuai tabel sinkronisasi PRD Bagian 9.
     */
    public function cancelOrder(Order $order, ?string $reason = null, bool $byAdmin = false): Order
    {
        return DB::transaction(function () use ($order, $reason, $byAdmin) {
            $lockedOrder = Order::where('id', $order->id)
                ->with('items')
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PENDING_PAYMENT || $lockedOrder->cancelled_at !== null) {
                if ($byAdmin) {
                    throw new RuntimeException('Admin hanya dapat membatalkan pesanan yang berstatus Menunggu Pembayaran. Jika bukti pembayaran tidak valid, tolak melalui verifikasi pembayaran.');
                }

                throw new RuntimeException('Pesanan tidak dapat dibatalkan karena bukti pembayaran sudah diunggah atau pesanan sudah diproses.');
            }

            $itemProductIds = $lockedOrder->items->pluck('product_id')->sort()->values()->all();
            $products = Product::withTrashed()
                ->whereIn('id', $itemProductIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($lockedOrder->items as $item) {
                $product = $products->get($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $defaultReason = $byAdmin ? 'Dibatalkan oleh admin.' : 'Dibatalkan oleh customer sebelum membayar.';
            $lockedOrder->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancel_reason' => $reason ? trim($reason) : $defaultReason,
            ]);

            return $lockedOrder->fresh(['items', 'payment']);
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'FS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
