<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            // Kolom lama kupon tidak lagi wajib diisi.
            $table->string('code')->nullable()->change();

            $table->enum('discount_type', [
                'percentage',
                'fixed'
            ])->nullable()->change();

            $table->decimal('discount_value', 12, 2)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan kolom menjadi NOT NULL,
        // karena data banner baru tidak mengisi kolom kupon.
    }
};
