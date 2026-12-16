<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_method',
        'payment_status',
        'amount',

        // Xendit
        'payment_gateway',
        'external_id',
        'xendit_session_id',
        'payment_url',
        'gateway_status',
        'gateway_payment_id',

        // Data pembayaran lama
        'proof_of_payment',
        'verified_by',
        'verified_at',
        'paid_at',
    ];
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    // Pembayaran milik satu pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Admin yang memverifikasi pembayaran
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
