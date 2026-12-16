<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class XenditPaymentController extends Controller
{
    // Membuat Payment Session Xendit untuk pesanan pelanggan
    public function createSession(Order $order)
    {
        // Memastikan pesanan milik pelanggan yang sedang login.
        abort_unless(
            $order->user_id === auth()->id(),
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $secretKey = config('services.xendit.secret_key');

        if (!$secretKey) {
            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('error', 'Konfigurasi Xendit belum tersedia.');
        }

        try {
            // Mengunci baris pembayaran sejak awal proses
            // Permintaan lain untuk pembayaran yang sama harus menunggu
            $result = DB::transaction(function () use ($order, $secretKey) {
                $payment = Payment::where('order_id', $order->id)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with('error', 'Data pembayaran tidak ditemukan.');
                }

                // Tidak membuat sesi baru jika sudah lunas
                if ($payment->payment_status === 'paid') {
                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with('success', 'Pesanan ini sudah dibayar.');
                }

                // Hanya pembayaran unpaid dan pending yang dapat diproses
                if (
                    !in_array(
                        $payment->payment_status,
                        ['unpaid', 'pending'],
                        true
                    )
                ) {
                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with('error', 'Status pembayaran tidak dapat diproses.');
                }
                $baseUrl = rtrim(
                    config('services.xendit.base_url'),
                    '/'
                );

                // Memeriksa sesi sebelumnya jika tersedia
                if (
                    $payment->payment_url &&
                    $payment->xendit_session_id
                ) {
                    // Validasi ID sebelum digunakan pada URL API
                    if (
                        !preg_match(
                            '/^ps-[a-zA-Z0-9]{24}$/',
                            $payment->xendit_session_id
                        )
                    ) {
                        logger()->warning(
                            'Format Session ID tersimpan tidak valid.',
                            ['payment_id' => $payment->id]
                        );

                        return redirect()
                            ->route('customer.orders.show', $order->id)
                            ->with('error', 'Data sesi pembayaran tidak valid.');
                    }

                    $sessionResponse = Http::withBasicAuth($secretKey, '')
                        ->acceptJson()
                        ->timeout(15)
                        ->get(
                            $baseUrl . '/sessions/' .
                            $payment->xendit_session_id
                        );

                    if (!$sessionResponse->successful()) {
                        logger()->error(
                            'Gagal memeriksa sesi Xendit sebelumnya.',
                            [
                                'payment_id' => $payment->id,
                                'http_status' => $sessionResponse->status(),
                            ]
                        );

                        return redirect()
                            ->route('customer.orders.show', $order->id)
                            ->with('error', 'Gagal memeriksa status pembayaran.');
                    }

                    $existingSession = $sessionResponse->json();

                    // Cocokkan identitas sesi dengan database
                    if (
                        !is_array($existingSession) ||
                        ($existingSession['payment_session_id'] ?? null)
                        !== $payment->xendit_session_id ||
                        ($existingSession['reference_id'] ?? null)
                        !== $payment->external_id ||
                        ($existingSession['session_type'] ?? null) !== 'PAY' ||
                        ($existingSession['mode'] ?? null) !== 'PAYMENT_LINK' ||
                        ($existingSession['currency'] ?? null) !== 'IDR' ||
                        !isset($existingSession['amount']) ||
                        !is_numeric($existingSession['amount']) ||
                        (int) $existingSession['amount']
                        !== (int) round((float) $payment->amount)
                    ) {
                        logger()->warning(
                            'Data sesi Xendit tidak cocok dengan pembayaran.',
                            ['payment_id' => $payment->id]
                        );

                        return redirect()
                            ->route('customer.orders.show', $order->id)
                            ->with('error', 'Data sesi pembayaran tidak cocok.');
                    }

                    $sessionStatus = $existingSession['status'] ?? null;

                    // Sesi masih aktif: gunakan URL sebelumnya
                    if ($sessionStatus === 'ACTIVE') {
                        if (
                            !filter_var(
                                $payment->payment_url,
                                FILTER_VALIDATE_URL
                            ) ||
                            parse_url(
                                $payment->payment_url,
                                PHP_URL_SCHEME
                            ) !== 'https'
                        ) {
                            return redirect()
                                ->route('customer.orders.show', $order->id)
                                ->with('error', 'URL pembayaran tidak valid.');
                        }

                        return redirect()->away($payment->payment_url);
                    }

                    // Sesi sudah selesai: tunggu webhook
                    if ($sessionStatus === 'COMPLETED') {
                        $payment->update([
                            'gateway_status' => 'COMPLETED',
                        ]);

                        return redirect()
                            ->route('customer.orders.show', $order->id)
                            ->with(
                                'info',
                                'Pembayaran telah diselesaikan. Status pesanan sedang diperbarui.'
                            );
                    }

                    // Hanya sesi EXPIRED atau CANCELED yang boleh diganti
                    if (
                        !in_array(
                            $sessionStatus,
                            ['EXPIRED', 'CANCELED'],
                            true
                        )
                    ) {
                        logger()->warning(
                            'Status sesi Xendit tidak dikenali.',
                            [
                                'payment_id' => $payment->id,
                                'status' => $sessionStatus,
                            ]
                        );

                        return redirect()
                            ->route('customer.orders.show', $order->id)
                            ->with('error', 'Status sesi pembayaran tidak dikenali.');
                    }

                    $payment->update([
                        'gateway_status' => $sessionStatus,
                    ]);
                }

                // Gunakan referensi transaksi yang sudah tersimpan
                $externalId = $payment->external_id
                    ?: 'PZ-' . Str::upper(Str::random(20));

                // URL kembali setelah pelanggan menyelesaikan pembayaran
                $returnUrl = route('customer.orders.show', [
                    'order' => $order->id,
                ]);

                $payload = [
                    'reference_id' => $externalId,
                    'session_type' => 'PAY',
                    'mode' => 'PAYMENT_LINK',
                    'amount' => (int) round((float) $payment->amount),
                    'currency' => 'IDR',
                    'country' => 'ID',
                    'capture_method' => 'AUTOMATIC',
                    'description' => 'Pembayaran Pesanan ' . $order->order_number,
                    'expires_at' => now()->addMinutes(15)->toIso8601String(),
                    'success_return_url' => $returnUrl,
                    'cancel_return_url' => $returnUrl,
                ];

                // Buat sesi baru di Xendit
                $response = Http::withBasicAuth($secretKey, '')
                    ->acceptJson()
                    ->asJson()
                    ->timeout(30)
                    ->post($baseUrl . '/sessions', $payload);

                if (!$response->successful()) {
                    logger()->error(
                        'Xendit Payment Session gagal dibuat.',
                        [
                            'order_id' => $order->id,
                            'http_status' => $response->status(),
                            'response' => $response->json(),
                        ]
                    );

                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with(
                            'error',
                            'Gagal membuat sesi pembayaran. Silakan coba kembali.'
                        );
                }

                $session = $response->json();

                if (!is_array($session)) {
                    logger()->error(
                        'Respons Xendit bukan JSON yang valid.',
                        ['order_id' => $order->id]
                    );

                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with('error', 'Respons pembayaran dari Xendit tidak valid.');
                }

                $paymentUrl = $session['payment_link_url'] ?? null;

                // Validasi seluruh informasi sesi
                $validSession =
                    ($session['status'] ?? null) === 'ACTIVE' &&
                    ($session['reference_id'] ?? null) === $externalId &&
                    ($session['session_type'] ?? null) === 'PAY' &&
                    ($session['mode'] ?? null) === 'PAYMENT_LINK' &&
                    ($session['currency'] ?? null) === 'IDR' &&
                    isset($session['amount']) &&
                    is_numeric($session['amount']) &&
                    (int) $session['amount']
                    === (int) round((float) $payment->amount) &&
                    is_string($session['payment_session_id'] ?? null) &&
                    preg_match(
                        '/^ps-[a-zA-Z0-9]{24}$/',
                        $session['payment_session_id']
                    ) &&
                    is_string($paymentUrl) &&
                    filter_var($paymentUrl, FILTER_VALIDATE_URL) &&
                    parse_url($paymentUrl, PHP_URL_SCHEME) === 'https';

                if (!$validSession) {
                    logger()->error(
                        'Validasi respons Payment Session Xendit gagal.',
                        [
                            'order_id' => $order->id,
                            'reference_id' => $externalId,
                        ]
                    );

                    return redirect()
                        ->route('customer.orders.show', $order->id)
                        ->with('error', 'Data sesi pembayaran dari Xendit tidak valid.');
                }

                // Simpan sesi ketika baris pembayaran masih terkunci
                $payment->update([
                    'payment_gateway' => 'xendit',
                    'external_id' => $externalId,
                    'xendit_session_id' => $session['payment_session_id'],
                    'payment_url' => $paymentUrl,
                    'gateway_status' => 'ACTIVE',
                    'payment_status' => 'pending',
                ]);

                return redirect()->away($paymentUrl);

            }, 1); // Tidak mengulang transaksi otomatis

            return $result;

        } catch (\Throwable $e) {
            logger()->error('Kesalahan integrasi Xendit.', [
                'order_id' => $order->id,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with(
                    'error',
                    'Terjadi kesalahan saat menghubungi layanan pembayaran.'
                );
        }
    }

}
