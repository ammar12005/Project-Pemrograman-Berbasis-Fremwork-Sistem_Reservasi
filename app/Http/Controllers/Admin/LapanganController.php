<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Mengambil data reservasi berdasarkan kode.
     * Admin dapat mengakses semua reservasi.
     * Pelanggan hanya dapat mengakses reservasi miliknya.
     */
    private function ambilReservasi(string $kode): Reservasi
    {
        $query = Reservasi::with('lapangan')
            ->where('kode', $kode);

        /** @var User|null $user */
        $user = Auth::user();

        if (!$user || !$user->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        return $query->firstOrFail();
    }

    /**
     * Memperbarui status pembayaran berdasarkan respons Midtrans.
     *
     * PENTING:
     * Midtrans hanya mengubah status pembayaran.
     * Status reservasi tetap menunggu sampai admin mengonfirmasi.
     */
    private function terapkanStatus(
        Reservasi $reservasi,
        ?string $transaksi,
        ?string $fraud,
        ?string $tipe
    ): void {

        // Pembayaran berhasil
        if (
            $transaksi === 'settlement' ||
            ($transaksi === 'capture' && $fraud === 'accept')
        ) {
            $reservasi->update([
                'status_bayar' => 'lunas',
                'metode_bayar' => $tipe,
                'dibayar_pada' => $reservasi->dibayar_pada ?? now(),
            ]);
        }

        // Pembayaran ditolak atau dibatalkan
        elseif (in_array($transaksi, ['deny', 'cancel'])) {
            $reservasi->update([
                'status_bayar' => 'gagal',
                'snap_token' => null,
            ]);
        }

        // Pembayaran kedaluwarsa
        elseif ($transaksi === 'expire') {
            $reservasi->update([
                'status_bayar' => 'kedaluwarsa',
                'snap_token' => null,
            ]);
        }

        // Status pending tidak mengubah data.
        // Status reservasi tidak pernah dikonfirmasi otomatis.
    }

    /**
     * Membuat Snap Token untuk pembayaran.
     * Dipanggil ketika pelanggan menekan tombol Bayar Sekarang.
     */
    public function token(string $kode)
    {
        $reservasi = $this->ambilReservasi($kode);

        // Cek apakah sudah lunas
        if ($reservasi->status_bayar === 'lunas') {
            return response()->json([
                'message' => 'Reservasi ini sudah dibayar.'
            ], 422);
        }

        // Cek apakah reservasi dibatalkan
        if ($reservasi->status === 'batal') {
            return response()->json([
                'message' => 'Reservasi ini sudah dibatalkan.'
            ], 422);
        }

        // Gunakan kembali token yang masih tersimpan
        if ($reservasi->snap_token) {
            return response()->json([
                'token' => $reservasi->snap_token
            ]);
        }

        // Membuat Order ID
        $orderId = $reservasi->kode . '-' . time();

        // Parameter transaksi Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $reservasi->total,
            ],

            'customer_details' => [
                'first_name' => $reservasi->nama,
                'phone' => $reservasi->phone,
            ],

            'item_details' => [
                [
                    'id' => (string) $reservasi->lapangan_id,
                    'price' => (int) $reservasi->total,
                    'quantity' => 1,
                    'name' => substr(
                        'Sewa ' . $reservasi->lapangan->nama,
                        0,
                        50
                    ),
                ]
            ],
        ];

        try {
            // Meminta Snap Token ke Midtrans
            $snapToken = Snap::getSnapToken($params);

        } catch (\Throwable $e) {

            Log::error('Midtrans Snap Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Gagal membuat pembayaran. Silakan coba lagi.'
            ], 500);
        }

        // Simpan Order ID dan Snap Token
        $reservasi->update([
            'order_id' => $orderId,
            'snap_token' => $snapToken,
        ]);

        return response()->json([
            'token' => $snapToken
        ]);
    }

    /**
     * Mengecek status pembayaran langsung ke Midtrans.
     * Dipanggil melalui tombol Cek Status Pembayaran.
     */
    public function cekStatus(string $kode)
    {
        $reservasi = $this->ambilReservasi($kode);

        // Pastikan pembayaran sudah pernah dimulai
        if (!$reservasi->order_id) {
            return response()->json([
                'message' => 'Pembayaran belum pernah dimulai.'
            ], 422);
        }

        try {
            // Meminta status transaksi ke Midtrans
            $hasil = (object) Transaction::status(
                $reservasi->order_id
            );

        } catch (\Throwable $e) {

            Log::error('Midtrans Check Status Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Gagal mengecek status pembayaran.'
            ], 500);
        }

        // Terapkan status pembayaran
        $this->terapkanStatus(
            $reservasi,
            $hasil->transaction_status ?? null,
            $hasil->fraud_status ?? null,
            $hasil->payment_type ?? null
        );

        // Ambil data terbaru
        $reservasi->refresh();

        return response()->json([
            'status_bayar' => $reservasi->status_bayar,
            'status' => $reservasi->status,
        ]);
    }

    /**
     * Webhook notifikasi dari Midtrans.
     * Dipanggil otomatis ketika status transaksi berubah.
     */
    public function notifikasi(Request $request)
    {
        try {
            // Validasi notifikasi melalui Midtrans
            $notif = new Notification();

        } catch (\Throwable $e) {

            Log::error('Midtrans Notification Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Notifikasi tidak valid.'
            ], 400);
        }

        // Cari reservasi berdasarkan Order ID
        $reservasi = Reservasi::where(
            'order_id',
            $notif->order_id
        )->first();

        if (!$reservasi) {
            return response()->json([
                'message' => 'Order tidak ditemukan.'
            ], 404);
        }

        // Terapkan status pembayaran
        $this->terapkanStatus(
            $reservasi,
            $notif->transaction_status ?? null,
            $notif->fraud_status ?? null,
            $notif->payment_type ?? null
        );

        return response()->json([
            'message' => 'OK'
        ]);
    }
}
