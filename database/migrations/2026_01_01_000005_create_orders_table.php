<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('order_number', 50)->unique();
            $table->dateTime('order_date');
            $table->string('recipient_name');
            $table->string('recipient_phone', 30);
            $table->text('shipping_address');
            $table->unsignedBigInteger('total_amount'); // Bilangan bulat rupiah, tanpa ongkir
            $table->enum('status', [
                'Menunggu Pembayaran',
                'Menunggu Verifikasi',
                'Diproses',
                'Dikirim',
                'Selesai',
                'Dibatalkan',
            ])->default('Menunggu Pembayaran');
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('order_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
