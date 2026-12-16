<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();

            // Informasi promo
            $table->string('name');
            $table->string('code')->unique();
            $table->string('label')->nullable();
            $table->text('description')->nullable();

            // Aturan diskon
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 12, 2);
            $table->decimal('min_purchase', 12, 2)->default(0);
            $table->decimal('max_discount', 12, 2)->nullable();

            // Batas penggunaan
            $table->unsignedInteger('usage_limit')->nullable();

            // Periode promo
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            // Gambar promo
            $table->string('background_image')->nullable();
            $table->string('decoration_image')->nullable();

            // Tampilan landing page
            $table->string('link')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
