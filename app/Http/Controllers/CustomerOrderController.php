<?php

namespace App\Http\Controllers;

use App\Models\Order;

class CustomerOrderController extends Controller
{
    // Menampilkan riwayat pesanan pelanggan.
    public function index()
    {
        $orders = Order::with(['payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('landing.riwayat-pesanan', compact('orders'));
    }

    // Menampilkan detail pesanan.
    public function show(Order $order)
    {
        // Pastikan pesanan hanya bisa dilihat pemiliknya.
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load([
            'orderItems',
            'payment',
        ]);

        return view('landing.konfirmasi-pesanan', compact('order'));
    }
}
