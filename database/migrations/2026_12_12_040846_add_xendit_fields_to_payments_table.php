<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_gateway')
                ->nullable()
                ->after('payment_method');

            $table->string('external_id')
                ->nullable()
                ->unique()
                ->after('payment_gateway');

            $table->string('xendit_session_id')
                ->nullable()
                ->after('external_id');

            $table->text('payment_url')
                ->nullable()
                ->after('xendit_session_id');

            $table->string('gateway_status')
                ->nullable()
                ->after('payment_url');

            $table->string('gateway_payment_id')
                ->nullable()
                ->after('gateway_status');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['external_id']);

            $table->dropColumn([
                'payment_gateway',
                'external_id',
                'xendit_session_id',
                'payment_url',
                'gateway_status',
                'gateway_payment_id',
            ]);
        });
    }
};