<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return view('pelanggans.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggans.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_pelanggan' => 'required|string|max:100',
        'no_hp'          => 'required|string|max:20',
    ]);

    // Ambil nomor urut terakhir untuk membuat kode otomatis (PLG-001, PLG-002, ...)
    $lastPelanggan = Pelanggan::orderByDesc('id')->first();

    if ($lastPelanggan && preg_match('/(\d+)$/', (string) $lastPelanggan->id_pelanggan, $matches)) {
        $nextNumber = ((int) $matches[1]) + 1;
    } else {
        $nextNumber = ((int) Pelanggan::max('id')) + 1;
    }

    // Cegah duplikat jika ada kode yang pernah diinput manual atau data tengah terhapus
    do {
        $kodePelanggan = 'PLG-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $nextNumber++;
    } while (Pelanggan::where('id_pelanggan', $kodePelanggan)->exists());

    $validated['id_pelanggan'] = $kodePelanggan;

    Pelanggan::create($validated);

    return redirect()->route('pelanggans.index')
        ->with('success', 'Data pelanggan berhasil ditambahkan.');
 }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggans.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'no_hp'          => 'required',
        ]);

        $pelanggan->update($request->all());
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}