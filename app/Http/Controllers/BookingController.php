<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Reservasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private const JAM_BUKA  = '07:00';
    private const JAM_TUTUP = '23:00';
    private const NOMOR_WA  = '6289676423399';

    public function create()
    {
        // Kembalikan isian form yang disimpan sebelum pengguna login/daftar.
        // session()->now() membuat old() terbaca di request ini lalu hilang sendiri.
        if ($draft = session()->pull('booking_draft')) {
            session()->now('_old_input', $draft);
        }

        return view('frontend.booking', [
            'lapangan' => Lapangan::where('aktif', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        // Wajib login sebelum booking dikirim. Isian disimpan agar tidak hilang.
        if (! Auth::check()) {
            session([
                'booking_draft' => $request->except('_token'),
                'url.intended'  => route('booking.create'),
            ]);

            return redirect()->route('login')
                ->with('status', 'Masuk atau daftar dulu untuk mengirim booking. Isian Anda sudah tersimpan.');
        }

        $data = $request->validate([
            'nama'        => 'required|string|max:100',
            'phone'       => 'required|string|max:20',
            'lapangan_id' => 'required|exists:lapangans,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'jam_mulai'   => 'required|date_format:H:i',
            'durasi'      => 'required|integer|min:1|max:4',
            'catatan'     => 'nullable|string|max:500',
        ]);

        $lapangan = Lapangan::findOrFail($data['lapangan_id']);

        if (! $lapangan->aktif) {
            return back()->withInput()->withErrors(['lapangan_id' => 'Lapangan ini sedang tidak tersedia.']);
        }

        $mulai   = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $selesai = $mulai->copy()->addHours((int) $data['durasi']);

        $buka  = Carbon::createFromFormat('H:i', self::JAM_BUKA);
        $tutup = Carbon::createFromFormat('H:i', self::JAM_TUTUP);

        // Jam operasional (selesai tidak boleh melewati tengah malam)
        if ($mulai->lt($buka) || $selesai->gt($tutup) || $selesai->toDateString() !== $mulai->toDateString()) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jam operasional ' . self::JAM_BUKA . ' - ' . self::JAM_TUTUP . '. Pilih jam mulai dan durasi yang masih di dalamnya.',
            ]);
        }

        // Tidak boleh booking jam yang sudah lewat hari ini
        $waktuMulai = Carbon::parse($data['tanggal'] . ' ' . $data['jam_mulai']);
        if ($waktuMulai->isPast()) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Jam mulai sudah lewat.']);
        }

        // Cek jadwal bentrok (reservasi batal tidak dihitung)
        $bentrok = Reservasi::where('lapangan_id', $lapangan->id)
            ->whereDate('tanggal', $data['tanggal'])
            ->where('status', '!=', 'batal')
            ->where('jam_mulai', '<', $selesai->format('H:i:s'))
            ->where('jam_selesai', '>', $mulai->format('H:i:s'))
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jadwal bentrok dengan reservasi lain. Pilih jam atau lapangan yang berbeda.',
            ]);
        }

        do {
            $kode = 'RSV-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (Reservasi::where('kode', $kode)->exists());

        $reservasi = Reservasi::create([
            'kode'        => $kode,
            'user_id'     => Auth::id(),
            'lapangan_id' => $lapangan->id,
            'nama'        => $data['nama'],
            'phone'       => $data['phone'],
            'tanggal'     => $data['tanggal'],
            'jam_mulai'   => $mulai->format('H:i:s'),
            'jam_selesai' => $selesai->format('H:i:s'),
            'total'       => $lapangan->harga * (int) $data['durasi'],
            'status'      => 'pending',
            'catatan'     => $data['catatan'] ?? null,
        ]);

        return redirect()->route('booking.sukses', $reservasi->kode);
    }

    public function sukses(string $kode)
    {
        $query = Reservasi::with('lapangan')->where('kode', $kode);

        /** @var User|null $user */
        $user = Auth::user();

        // Pelanggan hanya boleh melihat reservasinya sendiri; admin boleh semua.
        if (! $user || ! $user->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $reservasi = $query->firstOrFail();

               $sudahLunas = $reservasi->status_bayar === 'lunas';

        $keteranganBayar = $sudahLunas
            ? "Pembayaran: Lunas (via Midtrans)."
            : "Pembayaran: akan saya selesaikan online lewat tombol Bayar Sekarang di website.";

        $pesan = "Halo, saya sudah booking.\n"
            . "Kode: {$reservasi->kode}\n"
            . "Nama: {$reservasi->nama}\n"
            . "Lapangan: {$reservasi->lapangan->nama}\n"
            . "Tanggal: " . Carbon::parse($reservasi->tanggal)->format('d M Y') . "\n"
            . "Jam: " . substr($reservasi->jam_mulai, 0, 5) . " - " . substr($reservasi->jam_selesai, 0, 5) . "\n"
            . "Total: Rp " . number_format($reservasi->total, 0, ',', '.') . "\n\n"
            . $keteranganBayar;

        $linkWa = 'https://wa.me/' . self::NOMOR_WA . '?text=' . rawurlencode($pesan);

        return view('frontend.booking-sukses', compact('reservasi', 'linkWa'));
    }
}
