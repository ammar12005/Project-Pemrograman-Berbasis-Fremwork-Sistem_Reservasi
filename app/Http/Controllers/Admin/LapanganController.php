<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama'      => 'required|string|max:100',
            'lantai'    => 'required|string|max:50',
            'harga'     => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|max:5120',
            'aktif'     => 'required|boolean',
        ];
    }

    public function index()
    {
        return view('admin.lapangan.index', [
            'lapangan' => Lapangan::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.lapangan.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        Lapangan::create($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Lapangan ditambahkan.');
    }

    public function show(Lapangan $lapangan)
    {
        return view('admin.lapangan.show', [
            'lapangan' => $lapangan,
        ]);
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangan.form', ['lapangan' => $lapangan]);
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            if ($lapangan->foto) {
                Storage::disk('public')->delete($lapangan->foto);
            }
            $data['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        $lapangan->update($data);

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Lapangan diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->foto) {
            Storage::disk('public')->delete($lapangan->foto);
        }

        $lapangan->delete();

        return redirect()->route('admin.lapangan.index')
            ->with('success', 'Lapangan dihapus.');
    }
}
