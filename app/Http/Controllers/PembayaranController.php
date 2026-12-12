<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    private function ambilReservasi(string $kode): Reservasi
    {
        $query = Reservasi::with('lapangan')->where('kode', $kode);

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        return $query->firstOrFail();
    }

    /**
     * Terapkan status dari Midtrans ke reservasi (dipakai webhook dan cek status).
     */
    private function terapkanStatus(Reservasi $reservasi, ?string $transaksi, ?string $fraud, ?string $tipe): void
    {
        if ($transaksi === 'settlement' || ($transaksi === 'capture' && $fraud === 'accept')) {
            $reservasi->update([
                'status_bayar' => 'lunas',
                'status'       => $reservasi->status === 'pending' ? 'confirmed' : $reservasi->status,
                'metode_bayar' => $tipe,
                'dibayar_pada' => $reservasi->dibayar_pada ?? now(),
            ]);
        } elseif (in_array($transaksi, ['deny', 'cancel'])) {
            $reservasi->update(['status_bayar' => 'gagal', 'snap_token' => null]);
        } elseif ($transaksi === 'expire') {
            $reservasi->update(['status_bayar' => 'kedaluwarsa', 'snap_token' => null]);
        }
        // 'pending' tidak mengubah apa pun
    }

    /**
     * Buat Snap Token untuk satu reservasi (tombol Bayar Sekarang).
     */
    public function token(string $kode)
    {
        $reservasi = $this->ambilReservasi($kode);

        if ($reservasi->status_bayar === 'lunas') {
            return response()->json(['message' => 'Reservasi ini sudah dibayar.'], 422);
        }

        if ($reservasi->status === 'batal') {
            return response()->json(['message' => 'Reservasi ini sudah dibatalkan.'], 422);
        }

        // Pakai ulang token lama kalau masih ada, supaya order_id tidak dobel
        if ($reservasi->snap_token) {
            return response()->json(['token' => $reservasi->snap_token]);
        }

        $orderId = $reservasi->kode . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $reservasi->total,
            ],
            'customer_details' => [
                'first_name' => $reservasi->nama,
                'phone'      => $reservasi->phone,
            ],
            'item_details' => [[
                'id'       => (string) $reservasi->lapangan_id,
                'price'    => (int) $reservasi->total,
                'quantity' => 1,
                'name'     => substr('Sewa ' . $reservasi->lapangan->nama, 0, 50),
            ]],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Gagal membuat pembayaran: ' . $e->getMessage()], 500);
        }

        $reservasi->update([
            'order_id'   => $orderId,
            'snap_token' => $snapToken,
        ]);

        return response()->json(['token' => $snapToken]);
    }

    /**
     * Tanya langsung ke Midtrans: sudah dibayar atau belum? (tanpa webhook)
     */
    public function cekStatus(string $kode)
    {
        $reservasi = $this->ambilReservasi($kode);

        if (! $reservasi->order_id) {
            return response()->json(['message' => 'Pembayaran belum pernah dimulai.'], 422);
        }

        try {
            $hasil = (object) Transaction::status($reservasi->order_id);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Gagal cek status: ' . $e->getMessage()], 500);
        }

        $this->terapkanStatus(
            $reservasi,
            $hasil->transaction_status ?? null,
            $hasil->fraud_status ?? null,
            $hasil->payment_type ?? null
        );

        return response()->json([
            'status_bayar' => $reservasi->fresh()->status_bayar,
        ]);
    }

    /**
     * Webhook: Midtrans memanggil URL ini saat status pembayaran berubah.
     */
    public function notifikasi(Request $request)
    {
        try {
            $notif = new Notification();
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Notifikasi tidak valid.'], 400);
        }

        $reservasi = Reservasi::where('order_id', $notif->order_id)->first();

        if (! $reservasi) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        $this->terapkanStatus(
            $reservasi,
            $notif->transaction_status,
            $notif->fraud_status ?? null,
            $notif->payment_type ?? null
        );

        return response()->json(['message' => 'OK']);
    }
}
