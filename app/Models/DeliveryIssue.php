<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryIssue extends Model
{
    protected $fillable = [
        'order_id',
        'courier_id',
        'reason',
        'description',
        'status',
        'resolved_by',
        'resolution',
        'reported_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    // Pesanan yang mengalami kendala
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Kurir yang melaporkan kendala
    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    // Admin yang menyelesaikan kendala
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
