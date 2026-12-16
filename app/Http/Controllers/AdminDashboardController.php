<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Menu;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalMenus = Menu::count();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalCouriers = User::where('role', 'courier')->count();

        $totalOrders = Order::count();

        $todayOrders = Order::whereDate('created_at', today())->count();

        // Statistik status pesanan
        $pendingOrders = Order::whereIn('status', [
            'pending',
            'confirmed',
        ])->count();

        $processingOrders = Order::whereIn('status', [
            'processing',
            'ready_for_pickup',
            'assigned',
            'picked_up',
        ])->count();

        $onDeliveryOrders = Order::where('status', 'on_delivery')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $failedOrders = Order::where('status', 'delivery_failed')->count();

        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // Pesanan terbaru
        $latestOrders = Order::with([
            'customer',
            'courier',
            'payment',
        ])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.admindashboard', compact(
            'totalMenus',
            'totalCustomers',
            'totalCouriers',
            'totalOrders',
            'todayOrders',
            'pendingOrders',
            'processingOrders',
            'onDeliveryOrders',
            'completedOrders',
            'failedOrders',
            'cancelledOrders',
            'latestOrders'
        ));
    }
}
