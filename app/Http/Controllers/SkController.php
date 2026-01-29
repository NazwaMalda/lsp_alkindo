<?php

namespace App\Http\Controllers;

use App\Models\Sk;
use Illuminate\Http\Request;

class SkController extends Controller
{
    // Halaman admin
    public function index()
    {
        $sks = Sk::all();
        return view('admin.sks.index', compact('sks'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'tujuan' => 'required|string|max:500',
        ]);

        Sk::create($request->only(['keterangan', 'tujuan']));

        return redirect()->route('admin.sks.index')->with('success', 'Data SK berhasil ditambahkan!');
    }

    // Edit data
    public function edit($id)
    {
        $sk = Sk::findOrFail($id);
        return view('admin.sks.edit', compact('sk'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'tujuan' => 'required|string|max:500',
        ]);

        $sk = Sk::findOrFail($id);
        $sk->update($request->only(['keterangan', 'tujuan']));

        return redirect()->route('admin.sks.index')->with('success', 'Data SK berhasil diperbarui!');
    }

    // Hapus data
    public function destroy($id)
    {
        $sk = Sk::findOrFail($id);
        $sk->delete();

        return redirect()->route('admin.sks.index')->with('success', 'Data SK berhasil dihapus!');
    }

    // Halaman publik (tanpa tombol edit/hapus)
    public function publicIndex()
    {
        $sks = Sk::all();
        return view('sk', compact('sks'));
    }
}