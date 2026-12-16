<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Verifikasi callback token
        $callbackToken = config('services.xendit.webhook_token');
        $receivedToken = $request->header('x-callback-token');

        if (
            empty($callbackToken) ||
            empty($receivedToken) ||
            !hash_equals($callbackToken, $receivedToken)
        ) {
            Log::warning('Xendit webhook ditolak: token tidak valid.');

            return response()->json([
                'success' => false,
                'message' => 'Invalid callback token.',
            ], 401);
        }

        // Ambil data event
        $event = $request->input('event');
        $data = $request->input('data', []);

        if (!is_array($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook data.',
            ], 400);
        }

        $referenceId = $data['reference_id'] ?? null;

        $sessionId = $data['payment_session_id']
            ?? $data['id']
            ?? null;

        $sessionStatus = $data['status'] ?? null;

        if (!$referenceId || !$sessionId) {
            Log::warning('Xendit webhook: data referensi tidak lengkap.', [
                'event' => $event,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook payload.',
            ], 400);
        }

        // Validasi format Xendit Session ID
        if (!is_string($sessionId) || !preg_match('/^ps-[a-zA-Z0-9]{24}$/', $sessionId)) {
            Log::warning('Format Xendit Session ID tidak valid.');

            return response()->json([
                'success' => false,
                'message' => 'Invalid session ID.',
            ], 400);
        }

        // Cari pembayaran berdasarkan external_id
        $payment = Payment::where('external_id', $referenceId)
            ->first();

        // Jika pembayaran tidak ditemukan, abaikan webhook.
        if (!$payment) {
            Log::warning('Xendit webhook diabaikan: pembayaran tidak ditemukan.', [
                'reference_id' => $referenceId,
                'event' => $event,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Webhook acknowledged. Payment not found.',
            ], 200);
        }

        // Pastikan session ID cocok.
        if ($payment->xendit_session_id !== $sessionId) {
            Log::warning('Xendit webhook diabaikan: session ID tidak cocok.', [
                'payment_id' => $payment->id,
                'reference_id' => $referenceId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Webhook acknowledged. Session ID mismatch.',
            ], 200);
        }

        $expectedStatus = match ($event) {
            'payment_session.completed' => 'COMPLETED',
            'payment_session.expired' => 'EXPIRED',
            default => null,
        };

        if ($expectedStatus === null) {
            return response()->json([
                'success' => true,
                'message' => 'Webhook acknowledged. Event ignored.',
            ], 200);
        }

        // Verifikasi Payment Session langsung ke API Xendit.
        $secretKey = config('services.xendit.secret_key');

        if (!$secretKey) {
            Log::error('Xendit Secret Key tidak tersedia.');

            return response()->json([
                'success' => false,
                'message' => 'Payment verification unavailable.',
            ], 500);
        }

        try {
            $verificationResponse = Http::withBasicAuth($secretKey, '')
                ->acceptJson()
                ->timeout(15)
                ->get(
                    rtrim(config('services.xendit.base_url'), '/') .
                    '/sessions/' . $sessionId
                );

            if (!$verificationResponse->successful()) {
                Log::error('Gagal memverifikasi Payment Session ke Xendit.', [
                    'payment_id' => $payment->id,
                    'http_status' => $verificationResponse->status(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Payment verification failed.',
                ], 500);
            }

            $verifiedSession = $verificationResponse->json();

            // Pastikan data dari API Xendit cocok dengan database
            if (
                ($verifiedSession['payment_session_id'] ?? null) !== $payment->xendit_session_id ||
                ($verifiedSession['reference_id'] ?? null) !== $payment->external_id ||
                ($verifiedSession['status'] ?? null) !== $expectedStatus ||
                ($verifiedSession['session_type'] ?? null) !== 'PAY' ||
                ($verifiedSession['mode'] ?? null) !== 'PAYMENT_LINK' ||
                ($verifiedSession['currency'] ?? null) !== 'IDR' ||
                !isset($verifiedSession['amount']) ||
                (int) $verifiedSession['amount'] !== (int) round((float) $payment->amount)
            ) {
                Log::warning('Verifikasi Payment Session tidak cocok.', [
                    'payment_id' => $payment->id,
                    'reference_id' => $payment->external_id,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Webhook acknowledged. Verification mismatch.',
                ], 200);
            }

        } catch (\Throwable $e) {
            Log::error('Kesalahan saat verifikasi Payment Session.', [
                'payment_id' => $payment->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment verification unavailable.',
            ], 500);
        }



        // Proses perubahan status berdasarkan data API Xendit.
        DB::transaction(function () use ($payment, $expectedStatus, $verifiedSession) {

            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan referensi dan sesi masih cocok
            if (
                $payment->external_id !== $verifiedSession['reference_id'] ||
                $payment->xendit_session_id !== $verifiedSession['payment_session_id']
            ) {
                Log::warning('Data pembayaran berubah saat webhook diproses.', [
                    'payment_id' => $payment->id,
                ]);

                return;
            }

            // Jangan pernah mengubah pembayaran yang sudah lunas
            if ($payment->payment_status === 'paid') {
                return;
            }

            // Pembayaran berhasil
            if ($expectedStatus === 'COMPLETED') {

                $payment->update([
                    'payment_status' => 'paid',
                    'gateway_status' => 'COMPLETED',
                    'gateway_payment_id' => $verifiedSession['payment_id'] ?? null,
                    'paid_at' => now(),
                ]);

                $payment->order()->update([
                    'status' => 'confirmed',
                ]);

                Log::info('Pembayaran Piece-za berhasil dikonfirmasi.', [
                    'payment_id' => $payment->id,
                    'reference_id' => $verifiedSession['reference_id'],
                ]);
            }

            // Pembayaran kedaluwarsa
            elseif ($expectedStatus === 'EXPIRED') {

                // Hanya update jika pembayaran belum lunas
                $payment->update([
                    'gateway_status' => 'EXPIRED',
                ]);

                Log::info('Payment Session Xendit kedaluwarsa.', [
                    'payment_id' => $payment->id,
                ]);
            }
        });
        // Beri respons sukses kepada Xendit
        return response()->json([
            'success' => true,
            'message' => 'Webhook acknowledged.',
        ], 200);
    }
}
