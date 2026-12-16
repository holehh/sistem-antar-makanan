<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('courier_id')
                ->constrained('users')
                ->restrictOnDelete();

            // assigned, completed, cancelled
            $table->string('status')->default('assigned');

            $table->timestamp('assigned_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['courier_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_assignments');
    }
};
