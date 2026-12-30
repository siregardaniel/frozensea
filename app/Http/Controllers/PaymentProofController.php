<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentProofController extends Controller
{
    /**
     * Menampilkan file bukti pembayaran dari disk privat.
     * Hanya dapat diakses oleh pemilik pesanan atau admin (PRD Section 12 & 14).
     */
    public function show(Request $request, Order $order): BinaryFileResponse
    {
        $user = $request->user();

        if (! $user || (! $user->isAdmin() && $order->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke bukti pembayaran ini.');
        }

        $payment = $order->payment;

        if (! $payment || ! $payment->proof || ! Storage::disk('private')->exists($payment->proof)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        $fullPath = Storage::disk('private')->path($payment->proof);
        $mimeType = Storage::disk('private')->mimeType($payment->proof) ?: 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }
}
