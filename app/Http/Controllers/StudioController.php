<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::all();
        return view('studios.index', compact('studios'));
    }

    public function create()
    {
        return view('studios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_studio'     => 'required|unique:studios',
            'nama_studio'   => 'required',
            'tipe_ruangan'  => 'required',
            'harga_per_jam' => 'required|integer|min:0',
        ]);

        Studio::create([
            'id_studio'     => $request->id_studio,
            'nama_studio'   => $request->nama_studio,
            'tipe_ruangan'  => $request->tipe_ruangan,
            'harga_per_jam' => $request->harga_per_jam,
            'tersedia'      => true,
        ]);

        return redirect()->route('studios.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    public function edit(Studio $studio)
    {
        return view('studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $request->validate([
            'nama_studio'   => 'required',
            'tipe_ruangan'  => 'required',
            'harga_per_jam' => 'required|integer|min:0',
            'tersedia'      => 'required|boolean',
        ]);

        $studio->update($request->all());
        return redirect()->route('studios.index')->with('success', 'Studio berhasil diperbarui.');
    }

    public function destroy(Studio $studio)
    {
        $studio->delete();
        return redirect()->route('studios.index')->with('success', 'Studio berhasil dihapus.');
    }
}