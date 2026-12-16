<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_issues', function (Blueprint $table) {
            $table->id();

            // Pesanan yang mengalami kendala
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Kurir yang melaporkan kendala
            $table->foreignId('courier_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Jenis kendala
            $table->string('reason');

            // Penjelasan tambahan dari kurir
            $table->text('description')->nullable();

            // Status penanganan admin: open, resolved
            $table->string('status')->default('open');

            // Admin yang menangani laporan
            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tindakan atau penyelesaian dari admin
            $table->text('resolution')->nullable();

            // Waktu laporan dan penyelesaian
            $table->timestamp('reported_at')->nullable();
            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['courier_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_issues');
    }
};
