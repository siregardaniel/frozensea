<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $query = Order::with(['payment', 'items'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('order_date');

        $status = $request->query('status');
        if ($status && in_array($status, config('frozensea.order_statuses', []), true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(8)->withQueryString();
        $statuses = config('frozensea.order_statuses', []);

        return view('customer.orders.index', compact('orders', 'statuses', 'status'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->ensureOwner($request, $order);

        $order->load(['items.product', 'payment']);

        return view('customer.orders.show', compact('order'));
    }

    public function payment(Request $request, Order $order): View
    {
        $this->ensureOwner($request, $order);

        $order->load(['items', 'payment']);
        $bankDetails = $order->payment?->bank_details;

        return view('customer.orders.payment', compact('order', 'bankDetails'));
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        $request->validate([
            'proof' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'proof.required' => 'File bukti pembayaran wajib dipilih.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Format bukti pembayaran harus JPG atau PNG.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        try {
            $this->orderService->uploadPaymentProof($order, $request->file('proof'));
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan Anda sedang menunggu verifikasi admin.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->ensureOwner($request, $order);

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->orderService->cancelOrder($order, $validated['cancel_reason'] ?? null, false);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    private function ensureOwner(Request $request, Order $order): void
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }
}
