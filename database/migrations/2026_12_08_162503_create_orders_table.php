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

            $table->string('order_number')->unique();

            // Pelanggan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Kurir (boleh kosong sebelum ditugaskan)
            $table->foreignId('courier_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informasi penerima
            $table->string('recipient_name');
            $table->string('phone', 20);
            $table->text('delivery_address');
            $table->string('kecamatan')->nullable();
            $table->text('notes')->nullable();

            // Rincian harga
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);

            // Status pesanan
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
