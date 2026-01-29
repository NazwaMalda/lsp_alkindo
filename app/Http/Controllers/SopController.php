<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use Illuminate\Http\Request;

class SopController extends Controller
{
    // Halaman admin
    public function index()
    {
        $sops = Sop::all();
        return view('admin.sops.index', compact('sops'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'tujuan' => 'required|string|max:500',
            'ruang_lingkup' => 'required|string|max:500',
        ]);

        Sop::create($request->only(['keterangan', 'tujuan', 'ruang_lingkup']));

        return redirect()->route('admin.sops.index')->with('success', 'Data SOP berhasil ditambahkan!');
    }

    // Edit data
    public function edit($id)
    {
        $sop = Sop::findOrFail($id);
        return view('admin.sops.edit', compact('sop'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'tujuan' => 'required|string|max:500',
            'ruang_lingkup' => 'required|string|max:500',
        ]);

        $sop = Sop::findOrFail($id);
        $sop->update($request->only(['keterangan', 'tujuan', 'ruang_lingkup']));

        return redirect()->route('admin.sops.index')->with('success', 'Data SOP berhasil diperbarui!');
    }

    // Hapus data
    public function destroy($id)
    {
        $sop = Sop::findOrFail($id);
        $sop->delete();

        return redirect()->route('admin.sops.index')->with('success', 'Data SOP berhasil dihapus!');
    }

    // Halaman publik (tanpa tombol edit/hapus)
    public function publicIndex()
    {
        $sops = Sop::all();
        return view('sop', compact('sops'));
    }
}
