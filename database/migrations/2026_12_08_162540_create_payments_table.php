<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Satu pesanan memiliki satu data pembayaran
            $table->foreignId('order_id')
                ->unique()
                ->constrained('orders')
                ->cascadeOnDelete();

            // cod atau bank_transfer
            $table->string('payment_method');

            // unpaid, waiting_verification, paid, rejected
            $table->string('payment_status')->default('unpaid');

            $table->decimal('amount', 12, 2);

            // Bukti transfer
            $table->string('proof_of_payment')->nullable();

            // Admin yang memverifikasi pembayaran
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
