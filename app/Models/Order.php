<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\CourierAssignment;
use App\Models\DeliveryIssue;


class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'courier_id',
        'recipient_name',
        'phone',
        'delivery_address',
        'kecamatan',
        'notes',
        'subtotal',
        'delivery_fee',
        'discount',
        'total_price',
        'status',
        'promo_id',
        'customer_received_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_price' => 'decimal:2',

            'confirmed_at' => 'datetime',
            'processing_at' => 'datetime',
            'ready_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'on_delivery_at' => 'datetime',

            'customer_received_at' => 'datetime',
        ];
    }

    // Pelanggan pemilik pesanan
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Kurir yang ditugaskan
    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    // Detail menu dalam pesanan
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Pembayaran pesanan
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    // Riwayat penugasan kurir
    public function courierAssignments(): HasMany
    {
        return $this->hasMany(CourierAssignment::class);
    }

    // Bukti pengantaran pesanan
    public function deliveryProof(): HasOne
    {
        return $this->hasOne(DeliveryProof::class);
    }

    public function deliveryIssues(): HasMany
    {
        return $this->hasMany(DeliveryIssue::class);
    }

}
