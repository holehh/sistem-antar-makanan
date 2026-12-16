<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
        'kategori',
    ];

    // Riwayat detail pesanan yang menggunakan menu ini
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}