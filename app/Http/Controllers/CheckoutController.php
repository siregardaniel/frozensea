<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)
            ->with(['items' => function ($query) {
                $query->with(['product' => function ($q) {
                    $q->withTrashed()->with('category');
                }]);
            }])
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('warning', 'Keranjang Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $hasBlockingIssue = $cart->items->contains(fn (CartItem $item) => $item->hasBlockingIssue());
        if ($hasBlockingIssue) {
            return redirect()->route('cart.index')
                ->with('error', 'Terdapat produk di keranjang yang bermasalah (habis, tidak aktif, atau melebihi stok). Harap perbaiki atau hapus sebelum checkout.');
        }

        $bankAccounts = config('frozensea.bank_accounts', []);

        return view('customer.checkout', compact('cart', 'user', 'bankAccounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedMethods = array_keys(config('frozensea.bank_accounts', []));

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'min:8', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in($allowedMethods)],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor HP penerima wajib diisi.',
            'recipient_phone.min' => 'Nomor HP penerima minimal 8 karakter.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        try {
            $order = $this->orderService->checkout($request->user(), $validated);
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.payment', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat! Silakan lakukan transfer sesuai instruksi dan unggah bukti pembayaran.");
    }
}
