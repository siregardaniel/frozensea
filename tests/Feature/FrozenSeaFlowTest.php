<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class FrozenSeaFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function makeCustomer(string $email = 'cust@test.local'): User
    {
        $user = new User([
            'name' => 'Test Customer',
            'email' => $email,
            'phone' => '081299998888',
            'address' => 'Jl. Laut Biru No. 1, Jakarta',
            'password' => Hash::make('Password123!'),
        ]);
        $user->role = 'customer';
        $user->save();

        return $user;
    }

    private function makeAdmin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    private function makeCategory(string $name = 'Kategori Uji'): Category
    {
        return Category::create(['name' => $name, 'description' => 'Desc']);
    }

    private function makeProduct(Category $category, array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Produk Uji Beku',
            'description' => 'Deskripsi produk uji',
            'price' => 100000,
            'weight' => 500,
            'unit' => 'pack',
            'stock' => 5,
            'status' => 'Aktif',
            'is_featured' => false,
        ], $overrides));
    }

    public function test_guest_can_browse_home_catalog_and_product_detail(): void
    {
        $this->get('/')->assertOk()->assertSee('FrozenSea');
        $this->get('/catalog')->assertOk()->assertSee('Katalog Produk');

        $product = Product::active()->firstOrFail();
        $this->get(route('products.show', $product))->assertOk()->assertSee($product->name);
    }

    public function test_guest_is_redirected_to_login_for_cart_checkout_and_orders(): void
    {
        $product = Product::active()->where('stock', '>', 0)->firstOrFail();

        $this->get('/cart')->assertRedirect('/login');
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 1])->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/orders')->assertRedirect('/login');
    }

    public function test_registration_always_assigns_customer_role_even_if_role_tampered(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@test.local',
            'phone' => '081234560000',
            'address' => 'Jl. Pantai No. 10',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin', // Upaya manipulasi role
        ]);

        $response->assertRedirect(route('home'));
        $user = User::where('email', 'baru@test.local')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('Secret123!', $user->password));
    }

    public function test_customer_cannot_access_admin_and_admin_cannot_use_cart(): void
    {
        $customer = $this->makeCustomer();
        $admin = $this->makeAdmin();

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/cart')->assertForbidden();
        $this->actingAs($admin)->get('/checkout')->assertForbidden();
    }

    public function test_out_of_stock_product_cannot_be_added_and_quantity_cannot_exceed_stock(): void
    {
        $customer = $this->makeCustomer();
        $cat = $this->makeCategory('Uji Stok');
        $oos = $this->makeProduct($cat, ['name' => 'Habis Item', 'stock' => 0]);
        $limited = $this->makeProduct($cat, ['name' => 'Terbatas Item', 'stock' => 2]);

        $this->actingAs($customer)
            ->post('/cart', ['product_id' => $oos->id, 'quantity' => 1])
            ->assertSessionHas('error');

        $this->actingAs($customer)
            ->post('/cart', ['product_id' => $limited->id, 'quantity' => 3])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_uses_live_price_snapshots_decrements_stock_and_clears_cart(): void
    {
        $customer = $this->makeCustomer();
        $cat = $this->makeCategory('Uji Checkout');
        $product = $this->makeProduct($cat, ['name' => 'Salmon Snapshot', 'price' => 120000, 'stock' => 5]);

        $this->actingAs($customer)->post('/cart', ['product_id' => $product->id, 'quantity' => 2])->assertSessionHas('success');

        // Ubah harga produk setelah masuk keranjang (BR-16)
        $product->update(['price' => 135000]);

        $res = $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Budi Penerima',
            'recipient_phone' => '081122334455',
            'shipping_address' => 'Jl. Pengiriman No. 9',
            'payment_method' => 'Transfer BCA',
        ]);

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $res->assertRedirect(route('orders.payment', $order));

        // Total hanya harga barang * qty tanpa ongkos kirim (BR-18)
        $this->assertSame(270000, $order->total_amount);
        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->status);
        $this->assertSame(Payment::STATUS_PENDING_PAYMENT, $order->payment->status);
        $this->assertSame(3, $product->fresh()->stock); // BR-06
        $this->assertSame(0, CartItem::whereHas('cart', fn ($q) => $q->where('user_id', $customer->id))->count());

        // Ubah nama dan harga produk lagi -> pesanan lama TIDAK berubah (BR-17)
        $product->update(['name' => 'Salmon Nama Baru', 'price' => 200000]);
        $item = $order->items()->firstOrFail();
        $this->assertSame('Salmon Snapshot', $item->product_name);
        $this->assertSame(135000, $item->price);
    }

    public function test_stock_never_goes_negative_when_two_checkouts_race(): void
    {
        $cat = $this->makeCategory('Uji Concurrency');
        $product = $this->makeProduct($cat, ['stock' => 2, 'price' => 50000]);

        $c1 = $this->makeCustomer('c1@test.local');
        $c2 = $this->makeCustomer('c2@test.local');

        $cart1 = Cart::create(['user_id' => $c1->id]);
        CartItem::create(['cart_id' => $cart1->id, 'product_id' => $product->id, 'quantity' => 2]);

        $cart2 = Cart::create(['user_id' => $c2->id]);
        CartItem::create(['cart_id' => $cart2->id, 'product_id' => $product->id, 'quantity' => 2]);

        $service = app(OrderService::class);
        $payload = [
            'recipient_name' => 'Penerima',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Alamat',
            'payment_method' => 'Transfer BCA',
        ];

        $service->checkout($c1, $payload);
        $this->assertSame(0, $product->fresh()->stock);

        $this->expectException(RuntimeException::class);
        try {
            $service->checkout($c2, $payload);
        } finally {
            $this->assertSame(0, $product->fresh()->stock);
        }
    }

    public function test_end_to_end_payment_rejection_reupload_verification_and_status_sequence(): void
    {
        Storage::fake('private');

        $customer = $this->makeCustomer('flow@test.local');
        $otherCustomer = $this->makeCustomer('other@test.local');
        $admin = $this->makeAdmin();

        $cat = $this->makeCategory('Uji Flow');
        $product = $this->makeProduct($cat, ['price' => 100000, 'stock' => 10]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 2]);

        $order = app(OrderService::class)->checkout($customer, [
            'recipient_name' => 'Flow Buyer',
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Jl. Flow 123',
            'payment_method' => 'Transfer BCA',
        ]);

        // 1. Customer upload bukti (disk privat)
        $proof1 = UploadedFile::fake()->image('bukti1.jpg', 400, 300);
        $this->actingAs($customer)
            ->post(route('orders.payment.upload', $order), ['proof' => $proof1])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh()->load('payment');
        $this->assertSame(Order::STATUS_PENDING_VERIFICATION, $order->status);
        $this->assertSame(Payment::STATUS_PENDING_VERIFICATION, $order->payment->status);
        $firstProofPath = $order->payment->proof;
        Storage::disk('private')->assertExists($firstProofPath);

        // 2. Customer lain TIDAK bisa lihat pesanan/bukti milik orang lain (BR-10)
        $this->actingAs($otherCustomer)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($otherCustomer)->get(route('orders.payment-proof', $order))->assertForbidden();

        // Pemilik & Admin bisa akses bukti privat
        $this->actingAs($customer)->get(route('orders.payment-proof', $order))->assertOk();
        $this->actingAs($admin)->get(route('orders.payment-proof', $order))->assertOk();

        // 3. Setelah bukti diunggah, customer TIDAK bisa membatalkan pesanan (BR-13)
        $this->actingAs($customer)->post(route('orders.cancel', $order))->assertSessionHas('error');
        $this->assertSame(Order::STATUS_PENDING_VERIFICATION, $order->fresh()->status);

        // 4. Admin menolak tanpa alasan -> gagal validasi
        $this->actingAs($admin)->post(route('admin.orders.reject-payment', $order), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        // 5. Admin menolak dengan alasan -> pembayaran Ditolak, pesanan kembali Menunggu Pembayaran
        $this->actingAs($admin)->post(route('admin.orders.reject-payment', $order), [
            'rejection_reason' => 'Foto bukti buram, mohon unggah ulang.',
        ])->assertSessionHas('success');

        $order->refresh()->load('payment');
        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->status);
        $this->assertSame(Payment::STATUS_REJECTED, $order->payment->status);

        // 6. Customer unggah ulang bukti -> bukti lama terhapus (BR-14)
        $proof2 = UploadedFile::fake()->image('bukti2.png', 500, 350);
        $this->actingAs($customer)->post(route('orders.payment.upload', $order), ['proof' => $proof2])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh()->load('payment');
        $this->assertSame(Order::STATUS_PENDING_VERIFICATION, $order->status);
        Storage::disk('private')->assertMissing($firstProofPath);
        Storage::disk('private')->assertExists($order->payment->proof);

        // 7. Admin menerima pembayaran -> Terverifikasi & Diproses, paid_at terisi
        $this->actingAs($admin)->post(route('admin.orders.approve-payment', $order))->assertSessionHas('success');
        $order->refresh()->load('payment');
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertSame(Payment::STATUS_VERIFIED, $order->payment->status);
        $this->assertNotNull($order->payment->paid_at);

        // 8. Lompat status Diproses -> Selesai DITOLAK (BR-07)
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHas('error');
        $this->assertSame(Order::STATUS_PROCESSING, $order->fresh()->status);

        // 9. Admin tidak bisa batalkan pesanan yang sudah Diproses
        $this->actingAs($admin)->post(route('admin.orders.cancel', $order), ['cancel_reason' => 'Telat batal'])
            ->assertSessionHas('error');

        // 10. Urutan valid: Diproses -> Dikirim -> Selesai
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertSessionHas('success');
        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHas('success');
        $this->assertSame(Order::STATUS_COMPLETED, $order->fresh()->status);
        $this->assertSame(Payment::STATUS_VERIFIED, $order->payment->fresh()->status);
    }

    public function test_cancellation_restores_stock_exactly_once_and_keeps_payment_status_unchanged(): void
    {
        $customer = $this->makeCustomer('cancel@test.local');
        $cat = $this->makeCategory('Uji Cancel');
        $product = $this->makeProduct($cat, ['stock' => 7]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 3]);

        $order = app(OrderService::class)->checkout($customer, [
            'recipient_name' => 'Cancel Buyer',
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Jl. Cancel 1',
            'payment_method' => 'Transfer Mandiri',
        ]);
        $this->assertSame(4, $product->fresh()->stock);

        // Batalkan kali pertama -> stok kembali ke 7
        $this->actingAs($customer)->post(route('orders.cancel', $order), ['cancel_reason' => 'Salah pesan'])
            ->assertSessionHas('success');
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(Payment::STATUS_PENDING_PAYMENT, $order->payment->fresh()->status);

        // Batalkan kali kedua -> ditolak, stok TETAP 7 (BR-15)
        $this->actingAs($customer)->post(route('orders.cancel', $order))
            ->assertSessionHas('error');
        $this->assertSame(7, $product->fresh()->stock);
    }

    public function test_category_with_soft_deleted_product_cannot_be_deleted(): void
    {
        $admin = $this->makeAdmin();
        $cat = $this->makeCategory('Kategori Soft Delete');
        $product = $this->makeProduct($cat);

        // Soft delete produk
        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertSessionHas('success');
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        // Kategori tetap TIDAK boleh dihapus
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat))->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }
}
