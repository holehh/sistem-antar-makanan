<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable()->after('status');
            $table->timestamp('processing_at')->nullable()->after('confirmed_at');
            $table->timestamp('ready_at')->nullable()->after('processing_at');
            $table->timestamp('picked_up_at')->nullable()->after('ready_at');
            $table->timestamp('on_delivery_at')->nullable()->after('picked_up_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'confirmed_at',
                'processing_at',
                'ready_at',
                'picked_up_at',
                'on_delivery_at',
            ]);
        });
    }
};