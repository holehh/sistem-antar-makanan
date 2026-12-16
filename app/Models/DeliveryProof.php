<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryProof extends Model
{
    protected $fillable = [
        'order_id',
        'courier_id',
        'photo',
        'recipient_name',
        'notes',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
        ];
    }

    // Pesanan yang sudah diantarkan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Kurir yang mengantarkan pesanan
    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}
