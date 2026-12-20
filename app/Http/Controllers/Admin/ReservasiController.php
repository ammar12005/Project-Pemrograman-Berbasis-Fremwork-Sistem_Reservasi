<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    /**
     * Menampilkan daftar reservasi di halaman admin.
     */
    public function index(Request $request)
    {
        $reservasi = Reservasi::with('lapangan')
            ->when($request->status, function ($q, $v) {
                $q->where('status', $v);
            })
            ->when($request->tanggal, function ($q, $v) {
                $q->whereDate('tanggal', $v);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get()
            ->map(function ($r) {

                $jam = substr($r->jam_mulai, 0, 5)
                    . ' - '
                    . substr($r->jam_selesai, 0, 5);

                // Format nomor WhatsApp menjadi 62xxxxxxxx
                $nomor = preg_replace('/\D/', '', $r->phone);

                if (str_starts_with($nomor, '0')) {
                    $nomor = '62' . substr($nomor, 1);
                }

                // Detail reservasi
                $detail = "{$r->kode} ({$r->lapangan->nama}, "
                    . $r->tanggal->format('d M Y')
                    . ", {$jam})";

                $pesan = "Halo {$r->nama}, kami dari Badminton Arena.\n";

                // Pesan WhatsApp berdasarkan status reservasi
                if ($r->status === 'batal') {

                    $pesan .= "Booking Anda {$detail} telah dibatalkan. "
                        . "Silakan hubungi admin jika membutuhkan informasi lebih lanjut.";

                } elseif ($r->status === 'selesai') {

                    $pesan .= "Terima kasih sudah bermain di tempat kami "
                        . "(booking {$detail}). "
                        . "Kami tunggu kedatangan Anda berikutnya!";

                } elseif ($r->status === 'confirmed') {

                    $pesan .= "Booking Anda {$detail} telah DIKONFIRMASI oleh admin. "
                        . "Terima kasih, sampai jumpa di lapangan!";

                } elseif ($r->status_bayar === 'lunas') {

                    $pesan .= "Pembayaran booking {$detail} sudah kami terima. "
                        . "Saat ini reservasi Anda sedang menunggu konfirmasi admin.";

                } elseif (
                    $r->status_bayar === 'kedaluwarsa' ||
                    $r->status_bayar === 'gagal'
                ) {

                    $pesan .= "Pembayaran booking {$detail} belum berhasil. "
                        . "Silakan buka halaman booking Anda dan lakukan pembayaran kembali.";

                } else {

                    $pesan .= "Booking Anda {$detail} sudah kami terima, "
                        . "tetapi belum dibayar. "
                        . "Mohon selesaikan pembayaran melalui website kami.";
                }

                return [
                    'kode'         => $r->kode,
                    'nama'         => $r->nama,
                    'lapangan'     => $r->lapangan->nama,
                    'tanggal'      => $r->tanggal->format('Y-m-d'),
                    'jam'          => $jam,
                    'total'        => $r->total,
                    'status'       => $r->status,
                    'status_bayar' => $r->status_bayar,
                    'metode_bayar' => $r->metode_bayar,
                    'chat'         => 'https://wa.me/' . $nomor
                        . '?text=' . rawurlencode($pesan),
                ];
            })
            ->all();

        return view('admin.reservasi.index', [
            'reservasi' => $reservasi
        ]);
    }

    /**
     * Mengubah status reservasi oleh admin.
     */
    public function updateStatus(Request $request, string $kode)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,selesai,batal',
        ]);

        $reservasi = Reservasi::where('kode', $kode)
            ->firstOrFail();

        // Reservasi batal atau selesai tidak dapat diubah kembali
        if (in_array($reservasi->status, ['batal', 'selesai'])) {
            return back()->with(
                'error',
                "Reservasi {$kode} sudah {$reservasi->status} dan tidak bisa diubah lagi."
            );
        }

        // Konfirmasi hanya boleh dilakukan jika pembayaran lunas
        if (
            $data['status'] === 'confirmed' &&
            $reservasi->status_bayar !== 'lunas'
        ) {
            return back()->with(
                'error',
                "Reservasi {$kode} belum dibayar. Admin tidak dapat mengonfirmasi reservasi."
            );
        }

        // Reservasi harus sudah dikonfirmasi sebelum dinyatakan selesai
        if (
            $data['status'] === 'selesai' &&
            $reservasi->status !== 'confirmed'
        ) {
            return back()->with(
                'error',
                "Reservasi {$kode} harus dikonfirmasi terlebih dahulu."
            );
        }

        // Update status oleh admin
        $reservasi->update([
            'status' => $data['status']
        ]);

        return back()->with(
            'success',
            "Reservasi {$kode} berhasil diubah menjadi {$data['status']}."
        );
    }
}
