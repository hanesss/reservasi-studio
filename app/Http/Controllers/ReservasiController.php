<?php
/**
 * Controller : ReservasiController
 * Deskripsi  : Mengelola CRUD data reservasi admin (input pelanggan otomatis,
 *              perhitungan biaya di server, transaksi aman, dan update status studio).
 * Author     : Hanif Isma Nugraha
 * Version    : 2.0 (DB transaction, generateKode anti-duplikat & null-safe)
 * Updated    : 2026-12-30
 */

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Reservasi;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasis = Reservasi::with(['studio', 'pelanggan'])->latest()->get();

        return view('reservasis.index', compact('reservasis'));
    }

    public function create()
    {
        $studios = Studio::where('tersedia', true)->orderBy('id_studio')->get();

        return view('reservasis.create', compact('studios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'studio_id'      => 'required|exists:studios,id',
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required|date_format:H:i',
            'durasi'         => 'required|integer|min:1|max:12',
        ]);

        $hasil = DB::transaction(function () use ($validated) {
            $studio = Studio::lockForUpdate()->findOrFail($validated['studio_id']);

            if (!$studio->tersedia) {
                return ['error' => 'Maaf, studio sedang dipakai.'];
            }

            $noHp = trim($validated['no_hp']);
            $nama = trim($validated['nama_pelanggan']);

            // Ambil pelanggan lama berdasarkan no_hp, atau buat baru otomatis jika belum ada
            $pelanggan = Pelanggan::where('no_hp', $noHp)->first();

            if (!$pelanggan) {
                $pelanggan = Pelanggan::create([
                    'id_pelanggan'   => $this->generateKode(Pelanggan::class, 'id_pelanggan', 'PLG-', 3),
                    'nama_pelanggan' => $nama,
                    'no_hp'          => $noHp,
                ]);
            }

            $totalBiaya = (int) $studio->harga_per_jam * (int) $validated['durasi'];

            $reservasi = Reservasi::create([
                'id_reservasi'     => $this->generateKode(Reservasi::class, 'id_reservasi', 'RSV-', 4),
                'studio_id'        => $studio->id,
                'pelanggan_id'     => $pelanggan->id,
                'tanggal'          => $validated['tanggal'],
                'jam_mulai'        => $validated['jam_mulai'],
                'durasi'           => (int) $validated['durasi'],
                'total_biaya'      => $totalBiaya,
                'status_reservasi' => 'Booking',
            ]);

            $studio->update(['tersedia' => false]);

            return ['reservasi' => $reservasi];
        });

        if (isset($hasil['error'])) {
            return back()->withInput()->with('error', $hasil['error']);
        }

        return redirect()->route('reservasis.index')
            ->with('success', 'Reservasi ' . $hasil['reservasi']->id_reservasi . ' berhasil dibuat.');
    }

    public function selesai(Reservasi $reservasi)
    {
        DB::transaction(function () use ($reservasi) {
            $reservasi->update(['status_reservasi' => 'Selesai']);
            $reservasi->studio?->update(['tersedia' => true]);
        });

        return redirect()->route('reservasis.index')
            ->with('success', 'Reservasi selesai, studio kembali tersedia.');
    }

    public function destroy(Reservasi $reservasi)
    {
        DB::transaction(function () use ($reservasi) {
            if ($reservasi->status_reservasi === 'Booking') {
                $reservasi->studio?->update(['tersedia' => true]);
            }
            $reservasi->delete();
        });

        return redirect()->route('reservasis.index')
            ->with('success', 'Reservasi dihapus.');
    }

    private function generateKode(string $modelClass, string $column, string $prefix, int $pad): string
    {
        $nextNumber = ((int) $modelClass::max('id')) + 1;

        do {
            $kode = $prefix . str_pad((string) $nextNumber, $pad, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while ($modelClass::where($column, $kode)->exists());

        return $kode;
    }
}