<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;
use App\Models\DeliveryIssue;

class CourierController extends Controller
{
    // Dashboard kurir untuk menampilkan pesanan milik kurir yang sedang login
    public function index()
    {
        $courierId = auth()->id();

        $orders = Order::with([
            'customer',
            'orderItems',
            'deliveryProof',
        ])
            ->where('courier_id', $courierId)
            ->whereIn('status', [
                'assigned',
                'picked_up',
                'on_delivery',
                'delivery_failed',
                'completed',
            ])
            ->latest()
            ->paginate(10);

        $activeOrders = Order::where('courier_id', $courierId)
            ->whereIn('status', [
                'assigned',
                'picked_up',
                'on_delivery',
            ])
            ->count();

        $completedOrders = Order::where('courier_id', $courierId)
            ->where('status', 'completed')
            ->count();

        return view('kurir.kurirdashboard', compact(
            'orders',
            'activeOrders',
            'completedOrders'
        ));
    }

    // Kurir mengambil pesanan
    public function pickup(Order $order)
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedOrder->courier_id !== (int) auth()->id()) {
                abort(403, 'Pesanan ini bukan tugas Anda.');
            }

            if ($lockedOrder->status !== 'assigned') {
                return false;
            }

            $lockedOrder->update([
                'status' => 'picked_up',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'Pesanan tidak dapat diambil.');
        }

        return back()->with('success', 'Pesanan berhasil diambil.');
    }

    // kurir mulai mengantar
    public function startDelivery(Order $order)
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $lockedOrder->courier_id !== (int) auth()->id()) {
                abort(403, 'Pesanan ini bukan tugas Anda.');
            }

            if ($lockedOrder->status !== 'picked_up') {
                return false;
            }

            $lockedOrder->update([
                'status' => 'on_delivery',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'Pesanan belum dapat mulai diantarkan.');
        }

        return back()->with('success', 'Pengantaran berhasil dimulai.');
    }

    // Menampilkan from bukti pengantaran
    public function showDeliveryProof(Order $order)
    {
        if ((int) $order->courier_id !== (int) auth()->id()) {
            abort(403, 'Pesanan ini bukan tugas Anda.');
        }

        if ($order->status !== 'on_delivery') {
            abort(403, 'Pesanan belum dalam proses pengantaran.');
        }

        return view('kurir.delivery-proof', compact('order'));
    }

    // Menyimpan bukti pengantaran dan menyelesaikan pesanan
    public function storeDeliveryProof(Request $request, Order $order)
    {
        $validated = $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'recipient_name' => [
                'required',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'photo.required' => 'Foto bukti pengantaran wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
        ]);

        $photoPath = null;

        try {
            DB::transaction(function () use ($order, $validated, $request, &$photoPath) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memastikan pesanan milik kurir yang login.
                if ((int) $lockedOrder->courier_id !== (int) auth()->id()) {
                    abort(403, 'Pesanan ini bukan tugas Anda.');
                }

                // Memastikan pesanan sedang diantarkan.
                if ($lockedOrder->status !== 'on_delivery') {
                    abort(403, 'Pesanan belum dalam proses pengantaran.');
                }

                // Mencegah bukti pengantaran ganda
                if ($lockedOrder->deliveryProof()->exists()) {
                    abort(403, 'Bukti pengantaran sudah tersedia.');
                }

                // Simpan foto ke storage/app/public/delivery-proofs
                $photoPath = $request->file('photo')
                    ->store('delivery-proofs', 'public');

                // Simpan data bukti pengantaran
                $lockedOrder->deliveryProof()->create([
                    'courier_id' => auth()->id(),
                    'photo' => $photoPath,
                    'recipient_name' => $validated['recipient_name'],
                    'notes' => $validated['notes'] ?? null,
                    'delivered_at' => now(),
                ]);

                // Tandai pesanan selesai
                $lockedOrder->update([
                    'status' => 'completed',
                ]);

                // Tandai riwayat penugasan kurir selesai
                $lockedOrder->courierAssignments()
                    ->where('courier_id', auth()->id())
                    ->where('status', 'assigned')
                    ->update([
                        'status' => 'completed',
                    ]);
            });
        } catch (Throwable $e) {
            // Hapus foto jika transaksi database gagal
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return redirect()
            ->route('courier.dashboard')
            ->with('success', 'Bukti pengantaran berhasil disimpan. Pesanan telah selesai.');
    }

    // Menampilkan riwayat pengantaran kurir
    public function history()
    {
        $courierId = auth()->id();

        // Daftar pesanan selesai dan bermasalah
        $orders = Order::with([
            'customer',
            'orderItems',
            'deliveryProof',
        ])
            ->where('courier_id', $courierId)
            ->whereIn('status', [
                'completed',
                'delivery_failed',
            ])
            ->latest()
            ->paginate(10);

        // Jumlah pesanan yang berhasil diselesaikan.
        $completedOrders = Order::where('courier_id', $courierId)
            ->where('status', 'completed')
            ->count();

        // Jumlah pesanan yang mengalami kendala.
        $failedOrders = Order::where('courier_id', $courierId)
            ->where('status', 'delivery_failed')
            ->count();

        return view('kurir.history', compact(
            'orders',
            'completedOrders',
            'failedOrders'
        ));
    }

    // Menampilkan form laporan kendala pengantaran
    public function showDeliveryIssue(Order $order)
    {
        abort_unless(
            (int) $order->courier_id === (int) auth()->id(),
            403
        );

        abort_unless(
            in_array($order->status, ['picked_up', 'on_delivery'], true),
            403,
            'Pesanan belum berada dalam tahap pengantaran.'
        );

        $hasOpenIssue = $order->deliveryIssues()
            ->where('status', 'open')
            ->exists();

        if ($hasOpenIssue) {
            return redirect()
                ->route('courier.dashboard')
                ->with('error', 'Pesanan ini masih memiliki laporan kendala yang belum diselesaikan admin.');
        }

        return view('kurir.delivery-issue', compact('order'));
    }

    // Menyimpan laporan kendala pengantaran
    public function storeDeliveryIssue(Request $request, Order $order)
    {
        $validated = $request->validate([
            'reason' => [
                'required',
                'in:customer_unavailable,address_not_found,customer_unreachable,vehicle_problem,other',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'reason.required' => 'Silakan pilih alasan kendala.',
            'reason.in' => 'Alasan kendala tidak valid.',
            'description.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $result = DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan pesanan memang ditugaskan kepada kurir yang login
            if ((int) $lockedOrder->courier_id !== (int) auth()->id()) {
                return 'unauthorized';
            }

            // Laporan hanya dapat dibuat setelah makanan diambil.
            if (!in_array($lockedOrder->status, ['picked_up', 'on_delivery'], true)) {
                return 'invalid_status';
            }

            // Mencegah laporan aktif ganda untuk satu pesanan.
            $hasOpenIssue = DeliveryIssue::where('order_id', $lockedOrder->id)
                ->where('status', 'open')
                ->exists();

            if ($hasOpenIssue) {
                return 'already_reported';
            }

            DeliveryIssue::create([
                'order_id' => $lockedOrder->id,
                'courier_id' => auth()->id(),
                'reason' => $validated['reason'],
                'description' => $validated['description'] ?? null,
                'status' => 'open',
                'reported_at' => now(),
            ]);

            $lockedOrder->update([
                'status' => 'delivery_failed',
            ]);

            return 'success';
        });

        if ($result === 'unauthorized') {
            abort(403);
        }

        if ($result === 'invalid_status') {
            return redirect()
                ->route('courier.dashboard')
                ->with('error', 'Status pesanan tidak memungkinkan untuk melaporkan kendala.');
        }

        if ($result === 'already_reported') {
            return redirect()
                ->route('courier.dashboard')
                ->with('error', 'Masih ada laporan kendala yang belum diselesaikan admin.');
        }

        return redirect()
            ->route('courier.dashboard')
            ->with('success', 'Laporan kendala berhasil dikirim kepada admin.');
    }

}
