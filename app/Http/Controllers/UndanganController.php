<?php

namespace App\Http\Controllers;

use App\Models\Undangan;
use Illuminate\Http\Request;

class UndanganController extends Controller
{
    public function index()
    {
        $undangans = Undangan::all();
        return view('admin.undangans.index', compact('undangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('file')->store('undangan_files', 'public');

        Undangan::create([
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'file' => $path,
        ]);

        return redirect()->route('admin.undangans.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $undangan = Undangan::findOrFail($id);
        return view('admin.undangans.edit', compact('undangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $undangan = Undangan::findOrFail($id);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('undangan_files', 'public');
            $undangan->file = $path;
        }

        $undangan->update([
            'judul' => $request->judul,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('admin.undangans.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $undangan = Undangan::findOrFail($id);
        $undangan->delete();

        return redirect()->route('admin.undangans.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function publicIndex()
    {
        $undangans = Undangan::all();
        return view('undangan', compact('undangans'));
    }
}
