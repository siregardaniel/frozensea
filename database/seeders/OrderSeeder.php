<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $budi = User::where('email', 'budi@example.com')->first();
        $siti = User::where('email', 'siti@example.com')->first();

        if (! $budi || ! $siti) {
            return;
        }

        // Buat 1 file bukti pembayaran simulasi di disk privat untuk demo verifikasi admin
        $sampleProofPath = 'payment_proofs/demo-bukti-transfer.png';
        if (! Storage::disk('private')->exists($sampleProofPath)) {
            $img = imagecreatetruecolor(600, 400);
            $bg = imagecolorallocate($img, 240, 247, 252);
            $header = imagecolorallocate($img, 11, 57, 84);
            $accent = imagecolorallocate($img, 24, 144, 180);
            $text = imagecolorallocate($img, 30, 41, 59);
            $white = imagecolorallocate($img, 255, 255, 255);
            $green = imagecolorallocate($img, 22, 163, 74);

            imagefilledrectangle($img, 0, 0, 600, 400, $bg);
            imagefilledrectangle($img, 0, 0, 600, 75, $header);
            imagestring($img, 5, 28, 28, 'BUKTI TRANSFER SIMULASI - BCA MOBILE', $white);

            imagerectangle($img, 28, 100, 572, 365, $accent);
            imagestring($img, 5, 50, 125, 'Status Transaksi : BERHASIL (SIMULASI)', $green);
            imagestring($img, 4, 50, 165, 'Nomor Pesanan    : FS-20261229-0003', $text);
            imagestring($img, 4, 50, 195, 'Rekening Tujuan  : 8800-1234-5678 (BCA)', $text);
            imagestring($img, 4, 50, 225, 'Atas Nama        : PT FrozenSea Nusantara', $text);
            imagestring($img, 5, 50, 265, 'Nominal Transfer : Rp 310.000', $header);
            imagestring($img, 3, 50, 315, 'Catatan: Gambar ini dibuat otomatis oleh OrderSeeder', $accent);

            ob_start();
            imagepng($img);
            $pngData = ob_get_clean();
            imagedestroy($img);

            Storage::disk('private')->put($sampleProofPath, $pngData);
        }

        $salmon = Product::where('name', 'Fillet Salmon Atlantik Norwegia')->first();
        $prawn = Product::where('name', 'Udang Windu Jumbo (Tiger Prawn)')->first();
        $squid = Product::where('name', 'Cumi Tube Kupas Bersih')->first();
        $scallop = Product::where('name', 'Hokkaido Sea Scallop Kupas')->first();
        $mix = Product::where('name', 'Paket Seafood Mix Komplit')->first();

        if (! $salmon || ! $prawn || ! $squid || ! $scallop || ! $mix) {
            return;
        }

        // Order 1: Selesai (Budi)
        if (! Order::where('order_number', 'FS-20261225-0001')->exists()) {
            $order1 = Order::create([
                'user_id' => $budi->id,
                'order_number' => 'FS-20261225-0001',
                'order_date' => now()->subDays(4),
                'recipient_name' => $budi->name,
                'recipient_phone' => $budi->phone,
                'shipping_address' => $budi->address,
                'total_amount' => ($salmon->price * 2) + $prawn->price,
                'status' => Order::STATUS_COMPLETED,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $salmon->id,
                'product_name' => $salmon->name,
                'quantity' => 2,
                'price' => $salmon->price,
                'subtotal' => $salmon->price * 2,
            ]);
            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $prawn->id,
                'product_name' => $prawn->name,
                'quantity' => 1,
                'price' => $prawn->price,
                'subtotal' => $prawn->price,
            ]);
            Payment::create([
                'order_id' => $order1->id,
                'payment_method' => 'Transfer BCA',
                'amount' => $order1->total_amount,
                'proof' => $sampleProofPath,
                'status' => Payment::STATUS_VERIFIED,
                'paid_at' => now()->subDays(4)->addHours(2),
            ]);
        }

        // Order 2: Diproses (Siti)
        if (! Order::where('order_number', 'FS-20261227-0002')->exists()) {
            $order2 = Order::create([
                'user_id' => $siti->id,
                'order_number' => 'FS-20261227-0002',
                'order_date' => now()->subDays(2),
                'recipient_name' => $siti->name,
                'recipient_phone' => $siti->phone,
                'shipping_address' => $siti->address,
                'total_amount' => $scallop->price + $squid->price,
                'status' => Order::STATUS_PROCESSING,
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $scallop->id,
                'product_name' => $scallop->name,
                'quantity' => 1,
                'price' => $scallop->price,
                'subtotal' => $scallop->price,
            ]);
            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $squid->id,
                'product_name' => $squid->name,
                'quantity' => 1,
                'price' => $squid->price,
                'subtotal' => $squid->price,
            ]);
            Payment::create([
                'order_id' => $order2->id,
                'payment_method' => 'Transfer Mandiri',
                'amount' => $order2->total_amount,
                'proof' => $sampleProofPath,
                'status' => Payment::STATUS_VERIFIED,
                'paid_at' => now()->subDays(2)->addHour(),
            ]);
        }

        // Order 3: Menunggu Verifikasi (Budi)
        if (! Order::where('order_number', 'FS-20261229-0003')->exists()) {
            $order3 = Order::create([
                'user_id' => $budi->id,
                'order_number' => 'FS-20261229-0003',
                'order_date' => now()->subHours(3),
                'recipient_name' => $budi->name,
                'recipient_phone' => $budi->phone,
                'shipping_address' => $budi->address,
                'total_amount' => $mix->price * 2,
                'status' => Order::STATUS_PENDING_VERIFICATION,
            ]);

            OrderItem::create([
                'order_id' => $order3->id,
                'product_id' => $mix->id,
                'product_name' => $mix->name,
                'quantity' => 2,
                'price' => $mix->price,
                'subtotal' => $mix->price * 2,
            ]);
            Payment::create([
                'order_id' => $order3->id,
                'payment_method' => 'Transfer BCA',
                'amount' => $order3->total_amount,
                'proof' => $sampleProofPath,
                'status' => Payment::STATUS_PENDING_VERIFICATION,
            ]);
        }

        // Order 4: Menunggu Pembayaran (Siti)
        if (! Order::where('order_number', 'FS-20261229-0004')->exists()) {
            $order4 = Order::create([
                'user_id' => $siti->id,
                'order_number' => 'FS-20261229-0004',
                'order_date' => now()->subHour(),
                'recipient_name' => $siti->name,
                'recipient_phone' => $siti->phone,
                'shipping_address' => $siti->address,
                'total_amount' => $salmon->price,
                'status' => Order::STATUS_PENDING_PAYMENT,
            ]);

            OrderItem::create([
                'order_id' => $order4->id,
                'product_id' => $salmon->id,
                'product_name' => $salmon->name,
                'quantity' => 1,
                'price' => $salmon->price,
                'subtotal' => $salmon->price,
            ]);
            Payment::create([
                'order_id' => $order4->id,
                'payment_method' => 'Transfer BNI',
                'amount' => $order4->total_amount,
                'status' => Payment::STATUS_PENDING_PAYMENT,
            ]);
        }
    }
}
