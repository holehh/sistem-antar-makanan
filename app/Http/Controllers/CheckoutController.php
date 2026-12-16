<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $menuIds = array_keys($cart);

        $menus = Menu::whereIn('id', $menuIds)
            ->get()
            ->keyBy('id');

        // Pastikan semua menu dalam keranjang masih tersedia
        foreach ($cart as $menuId => $item) {
            if (!$menus->has($menuId)) {
                return redirect()
                    ->route('customer.cart')
                    ->with('error', 'Ada menu yang sudah tidak tersedia.');
            }
        }

        $subtotal = 0;

        foreach ($cart as $menuId => $item) {
            $menu = $menus->get($menuId);
            $quantity = (int) ($item['quantity'] ?? 0);

            $subtotal += $menu->harga * $quantity;
        }

        $deliveryFee = 8000;
        $total = $subtotal + $deliveryFee;

        return view('landing.checkout', compact(
            'cart',
            'menus',
            'subtotal',
            'deliveryFee',
            'total'
        ));
    }

    // Membuat pesanan dan data pembayaran Xendit
    public function store(Request $request)
    {
        // Validasi informasi pengiriman.
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'kecamatan' => 'required|string|max:255',
            'delivery_address' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $menuIds = array_keys($cart);

        $menus = Menu::whereIn('id', $menuIds)
            ->get()
            ->keyBy('id');

        // Validasi ketersediaan menu dan jumlah pesanan.
        $subtotal = 0;

        foreach ($cart as $menuId => $item) {
            if (!$menus->has($menuId)) {
                return redirect()
                    ->route('customer.cart')
                    ->with('error', 'Ada menu yang sudah tidak tersedia.');
            }

            $quantity = filter_var(
                $item['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($quantity === false || $quantity < 1 || $quantity > 99) {
                return redirect()
                    ->route('customer.cart')
                    ->with('error', 'Jumlah menu tidak valid.');
            }

            $menu = $menus->get($menuId);

            $subtotal += $menu->harga * $quantity;
        }

        // Perhitungan total pembayaran.
        $deliveryFee = 8000;
        $discount = 0;
        $total = $subtotal + $deliveryFee - $discount;

        try {
            // Simpan pesanan, detail pesanan, dan pembayaran.
            $order = DB::transaction(function () use ($validated, $cart, $menus, $subtotal, $deliveryFee, $discount, $total) {
                $order = Order::create([
                    'order_number' => 'PZ-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(4)),

                    'user_id' => auth()->id(),
                    'recipient_name' => $validated['recipient_name'],
                    'phone' => $validated['phone'],
                    'kecamatan' => $validated['kecamatan'],
                    'delivery_address' => $validated['delivery_address'],
                    'notes' => $validated['notes'] ?? null,

                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'discount' => $discount,
                    'total_price' => $total,

                    'status' => 'pending',
                ]);

                // Simpan snapshot menu yang dipesan.
                foreach ($cart as $menuId => $item) {
                    $menu = $menus->get($menuId);
                    $quantity = (int) $item['quantity'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'nama_menu' => $menu->nama_menu,
                        'harga' => $menu->harga,
                        'quantity' => $quantity,
                        'subtotal' => $menu->harga * $quantity,
                    ]);
                }

                // Buat data pembayaran melalui Xendit.
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'xendit',
                    'payment_gateway' => 'xendit',
                    'payment_status' => 'unpaid',
                    'amount' => $total,
                ]);

                return $order;
            });

            // Keranjang dikosongkan setelah pesanan berhasil disimpan.
            session()->forget('cart');

            // Lanjutkan ke proses pembuatan Payment Session.
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');

        } catch (\Throwable $e) {
            logger()->error('Gagal membuat pesanan Piece-za.', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('customer.checkout')
                ->withInput()
                ->with('error', 'Pesanan gagal dibuat. Silakan coba kembali.');
        }
    }
}
