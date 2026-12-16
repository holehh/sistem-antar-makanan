<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_proofs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('courier_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Lokasi foto bukti pengantaran
            $table->string('photo');

            // Nama orang yang menerima pesanan
            $table->string('recipient_name');

            // Catatan tambahan dari kurir
            $table->text('notes')->nullable();

            // Waktu pesanan berhasil diserahkan
            $table->timestamp('delivered_at');

            $table->timestamps();

            $table->index('courier_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_proofs');
    }
};
