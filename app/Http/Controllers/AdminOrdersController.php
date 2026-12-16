<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\CourierAssignment;
use App\Models\DeliveryIssue;

class AdminOrdersController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $orders = Order::with([
            'customer',
            'payment',
            'courier',
            'orderItems',
        ])
            ->latest()
            ->paginate(10);

        // Ambil hanya pengguna dengan role courier.
        $couriers = User::where('role', 'courier')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.adminorder', compact('orders', 'couriers'));
    }

    // Fungsi untuk Memulai proses persiapan pesanan.
    public function startPreparing(Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->with(
                'error',
                'Pesanan hanya dapat diproses jika sudah dikonfirmasi.'
            );
        }

        $order->update([
            'status' => 'processing',
        ]);

        return back()->with(
            'success',
            'Persiapan pesanan berhasil dimulai.'
        );
    }

    // Fungsi untuk menandai pesanan siap diambil kurir.
    public function markReadyForPickup(Order $order)
    {
        if ($order->status !== 'processing') {
            return back()->with(
                'error',
                'Pesanan harus dalam proses persiapan terlebih dahulu.'
            );
        }

        $order->update([
            'status' => 'ready_for_pickup',
        ]);

        return back()->with(
            'success',
            'Pesanan berhasil ditandai siap diambil kurir.'
        );
    }

    // Fungsi untuk menugaskan kurir
    public function assignCourier(Request $request, Order $order)
    {
        $validated = $request->validate([
            'courier_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where(fn($query) => $query->where('role', 'courier')),
            ],
        ], [
            'courier_id.required' => 'Silakan pilih kurir.',
            'courier_id.exists' => 'Kurir yang dipilih tidak valid.',
        ]);

        $result = DB::transaction(function () use ($order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa pembayaran.
            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if (!$payment || $payment->payment_status !== 'paid') {
                return 'unpaid';
            }

            // Penugasan hanya boleh dilakukan ketika pesanan siap,
            // sudah ditugaskan (untuk pergantian), atau mengalami
            // kegagalan pengantaran.
            if (
                !in_array($lockedOrder->status, [
                    'ready_for_pickup',
                    'assigned',
                    'delivery_failed',
                ], true)
            ) {
                return 'invalid_status';
            }

            // Cegah penugasan ulang kepada kurir yang sama.
            if ((int) $lockedOrder->courier_id === (int) $validated['courier_id']) {
                return 'same_courier';
            }

            // Batalkan riwayat penugasan aktif sebelumnya.
            CourierAssignment::where('order_id', $lockedOrder->id)
                ->where('status', 'assigned')
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            // Simpan penugasan baru.
            CourierAssignment::create([
                'order_id' => $lockedOrder->id,
                'courier_id' => $validated['courier_id'],
                'status' => 'assigned',
                'assigned_at' => now(),
            ]);

            // Perbarui kurir aktif pada tabel orders.
            $lockedOrder->update([
                'courier_id' => $validated['courier_id'],
                'status' => 'assigned',
            ]);

            return 'success';
        });

        if ($result === 'unpaid') {
            return back()->with(
                'error',
                'Pesanan belum memiliki pembayaran yang berhasil.'
            );
        }

        if ($result === 'invalid_status') {
            return back()->with(
                'error',
                'Pesanan belum siap ditugaskan atau statusnya tidak memungkinkan pergantian kurir.'
            );
        }

        if ($result === 'same_courier') {
            return back()->with(
                'error',
                'Kurir tersebut sudah ditugaskan untuk pesanan ini.'
            );
        }

        return back()->with(
            'success',
            'Kurir berhasil ditugaskan atau diganti.'
        );
    }

    // Menampilkan monitoring pengantaran
    public function deliveryIndex()
    {
        $orders = Order::with([
            'customer',
            'courier',
            'orderItems',
            'deliveryProof',
            'courierAssignments.courier',
        ])
            ->whereIn('status', [
                'assigned',
                'picked_up',
                'on_delivery',
                'delivery_failed',
                'completed',
            ])
            ->latest()
            ->paginate(10);

        $totalDeliveries = Order::whereNotNull('courier_id')->count();

        $activeDeliveries = Order::whereIn('status', [
            'assigned',
            'picked_up',
            'on_delivery',
        ])->count();

        $completedDeliveries = Order::where('status', 'completed')->count();

        $failedDeliveries = Order::where('status', 'delivery_failed')->count();

        return view('admin.deliveries.index', compact(
            'orders',
            'totalDeliveries',
            'activeDeliveries',
            'completedDeliveries',
            'failedDeliveries'
        ));
    }

    // Menampilkan detail pengantaran sebuah pesanan.
    public function deliveryDetail(Order $order)
    {
        $order->load([
            'customer',
            'courier',
            'orderItems',
            'payment',
            'deliveryProof',
            'courierAssignments.courier',
            'deliveryIssues',
        ]);

        return view('admin.deliveries.detail', compact('order'));
    }

    // Menampilkan seluruh bukti pengantaran.
    public function deliveryProofs()
    {
        $proofs = \App\Models\DeliveryProof::with([
            'order.customer',
            'order.courier',
        ])
            ->latest('delivered_at')
            ->paginate(10);

        return view('admin.deliveries.proofs', compact('proofs'));
    }

    // Menampilkan pesanan yang mengalami kendala pengantaran.
    public function deliveryIssues()
    {
        $issues = DeliveryIssue::with([
            'order.customer',
            'order.courier',
            'courier',
            'resolver',
        ])
            ->latest('reported_at')
            ->paginate(10);

        return view('admin.deliveries.issues', compact('issues'));
    }

    // Untuk menerima laporan dan melakukan validasi
    public function resolveDeliveryIssue(Request $request, DeliveryIssue $issue)
    {
        $validated = $request->validate([
            'resolution' => ['required', 'string', 'max:1000'],
        ], [
            'resolution.required' => 'Tindakan penyelesaian wajib diisi.',
            'resolution.max' => 'Tindakan penyelesaian maksimal 1000 karakter.',
        ]);

        if ($issue->status !== 'open') {
            return back()->with('error', 'Laporan kendala ini sudah diselesaikan.');
        }

        $issue->update([
            'status' => 'resolved',
            'resolved_by' => auth()->id(),
            'resolution' => $validated['resolution'],
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Laporan kendala berhasil diselesaikan.');
    }

}
