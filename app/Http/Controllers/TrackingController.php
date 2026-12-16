<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    public function show(Order $order)
    {
        // customer hanya boleh melihat pesanannya sendiri
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $order->load([
            'customer',
            'courier',
            'orderItems.menu',
            'payment',
            'deliveryProof',
            'courierAssignments',
            'deliveryIssues',
        ]);

        return view('landing.tracking', compact('order'));
    }

    public function confirmReceived(Order $order)
    {
        // memastika pesanan milik customer yang sedang login
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        // Pastikan pesanan sudah selesai diantarkan
        if ($order->status !== 'completed' || !$order->deliveryProof) {
            return back()->with(
                'error',
                'Pesanan belum selesai diantarkan.'
            );
        }

        // Cegah konfirmasi berulang
        if ($order->customer_received_at) {
            return redirect()
                ->route('customer.orders.index')
                ->with('info', 'Pesanan ini sudah Anda konfirmasi sebelumnya.');
        }

        // Simpan waktu konfirmasi customer
        $order->customer_received_at = now();
        $order->save();

        // Arahkan ke halaman riwayat pesanan
        return redirect()
            ->route('customer.orders.index')
            ->with('success', 'Terima kasih! Pesanan berhasil dikonfirmasi telah diterima.');
    }
}
