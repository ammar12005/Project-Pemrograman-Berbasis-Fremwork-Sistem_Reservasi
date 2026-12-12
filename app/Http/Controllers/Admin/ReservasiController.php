<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $reservasi = Reservasi::with('lapangan')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('tanggal', $v))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get()
            ->map(function ($r) {
                $jam = substr($r->jam_mulai, 0, 5) . ' - ' . substr($r->jam_selesai, 0, 5);

                // Ubah 0896xxxx / +62896xxxx / 62896xxxx menjadi 62896xxxx
                $nomor = preg_replace('/\D/', '', $r->phone);
                if (str_starts_with($nomor, '0')) {
                    $nomor = '62' . substr($nomor, 1);
                }

                                $detail = "{$r->kode} ({$r->lapangan->nama}, "
                    . $r->tanggal->format('d M Y') . ", {$jam})";

                    $pesan = "Halo {$r->nama}, kami dari Badminton Arena.\n";

                if ($r->status === 'batal') {
                    $pesan .= "Booking Anda {$detail} telah dibatalkan. "
                        . "Silakan buat booking baru jika masih ingin bermain.";
                } elseif ($r->status === 'selesai') {
                    $pesan .= "Terima kasih sudah bermain di tempat kami (booking {$detail}). "
                        . "Kami tunggu kedatangan Anda berikutnya!";
                } elseif ($r->status_bayar === 'lunas') {
                    $pesan .= "Pembayaran booking {$detail} sudah kami terima. "
                        . "Terima kasih, sampai jumpa di lapangan!";
                } elseif ($r->status_bayar === 'kedaluwarsa' || $r->status_bayar === 'gagal') {
                    $pesan .= "Pembayaran booking {$detail} belum berhasil. "
                        . "Silakan buka halaman booking Anda di website dan klik tombol Bayar Sekarang.";
                } else {
                    $pesan .= "Booking Anda {$detail} sudah kami terima, tetapi belum dibayar. "
                        . "Mohon selesaikan pembayaran lewat tombol Bayar Sekarang di halaman booking Anda di website.";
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
                    'chat'         => 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan),
                ];
            })
            ->all();

        return view('admin.reservasi.index', ['reservasi' => $reservasi]);
    }

    public function updateStatus(Request $request, string $kode)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,selesai,batal',
        ]);

        $reservasi = Reservasi::where('kode', $kode)->firstOrFail();

        // Reservasi yang sudah batal atau selesai tidak boleh diubah lagi
        if (in_array($reservasi->status, ['batal', 'selesai'])) {
            return back()->with('error', "Reservasi {$kode} sudah {$reservasi->status} dan tidak bisa diubah lagi.");
        }

        $reservasi->update(['status' => $data['status']]);

        return back()->with('success', "Reservasi {$kode} diubah menjadi {$data['status']}.");
    }
}
