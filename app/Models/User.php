<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // Semua pesanan yang dibuat pelanggan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Pesanan yang ditangani sebagai kurir
    public function deliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'courier_id');
    }

    // Pembayaran yang diverifikasi admin
    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }


    // Riwayat penugasan sebagai kurir
    public function courierAssignments(): HasMany
    {
        return $this->hasMany(CourierAssignment::class, 'courier_id');
    }

    // Bukti pengantaran yang dibuat kurir
    public function deliveryProofs(): HasMany
    {
        return $this->hasMany(DeliveryProof::class, 'courier_id');
    }


}
