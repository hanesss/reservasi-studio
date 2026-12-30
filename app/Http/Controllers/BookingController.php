<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use App\Models\Pelanggan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    // a. Halaman Beranda Publik (daftar studio & ketersediaan)
    public function index()
    {
        $studios = Studio::all();
        return view('public.index', compact('studios'));
    }

    // d. Form Reservasi
    public function create(Request $request)
    {
        $studios = Studio::where('tersedia', true)->get();
        $selectedStudioId = $request->studio_id;
        return view('public.booking', compact('studios', 'selectedStudioId'));
    }

    // e. Halaman Konfirmasi Pemesanan
    public function konfirmasi(Request $request)
    {
        $data = $request->validate([
            'studio_id'      => 'required|exists:studios,id',
            'nama_pelanggan' => 'required|string',
            'no_hp'          => 'required|string',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required',
            'durasi'         => 'required|integer|min:1',
        ]);

        $studio = Studio::findOrFail($data['studio_id']);
        $totalBiaya = $studio->harga_per_jam * $data['durasi'];

        return view('public.konfirmasi', compact('data', 'studio', 'totalBiaya'));
    }

    // Simpan data reservasi setelah dikonfirmasi
    public function store(Request $request)
    {
        $request->validate([
            'studio_id'      => 'required|exists:studios,id',
            'nama_pelanggan' => 'required|string',
            'no_hp'          => 'required|string',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required',
            'durasi'         => 'required|integer|min:1',
        ]);

        $studio = Studio::findOrFail($request->studio_id);

        if (!$studio->tersedia) {
            return redirect()->route('home')->with('error', 'Maaf, studio sudah dipakai.');
        }

        $pelanggan = Pelanggan::firstOrCreate(
            ['no_hp' => $request->no_hp],
            [
                'id_pelanggan'   => 'PLG-' . rand(100, 999),
                'nama_pelanggan' => $request->nama_pelanggan,
            ]
        );

        $totalBiaya = $studio->harga_per_jam * $request->durasi;

        $reservasi = Reservasi::create([
            'id_reservasi'     => 'RSV-' . rand(1000, 9999),
            'studio_id'        => $studio->id,
            'pelanggan_id'     => $pelanggan->id,
            'tanggal'          => $request->tanggal,
            'jam_mulai'        => $request->jam_mulai,
            'durasi'           => $request->durasi,
            'total_biaya'      => $totalBiaya,
            'status_reservasi' => 'Booking',
        ]);

        $studio->update(['tersedia' => false]);

        return redirect()->route('booking.sukses', $reservasi->id);
    }

    // f. Halaman Berhasil / Tiket Tagihan
    public function sukses(Reservasi $reservasi)
    {
        $reservasi->load(['studio', 'pelanggan']);
        return view('public.sukses', compact('reservasi'));
    }

    // Cetak Bukti Reservasi dalam format PDF (DomPDF)
    public function cetakPdf(Reservasi $reservasi)
    {
        $reservasi->load(['studio', 'pelanggan']);

        $pdf = Pdf::loadView('pdf.tiket', compact('reservasi'))
                ->setPaper('a4', 'portrait');

        return $pdf->download('Tiket-' . $reservasi->id_reservasi . '.pdf');
    }
}