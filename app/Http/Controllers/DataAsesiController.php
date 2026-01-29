<?php

namespace App\Http\Controllers;

use App\Models\DataAsesi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataAsesiController extends Controller
{
    public function index()
    {
        $dataAsesi = DataAsesi::latest()->get();
        return view('data_asesi.index', compact('dataAsesi'));
    }

    public function create()
    {
        return view('data_asesi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'klasifikasi'     => 'required|string',
            'subklasifikasi'  => 'required|string',
            'skema_jabker'    => 'required|string',
            'jenjang'         => 'required|integer',
            'masa_berlaku'    => 'required|date',
            'file_dokumen'    => 'nullable|mimes:pdf|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('file_dokumen')) {
            $input['file_dokumen'] = $request->file('file_dokumen')->store('uploads/asesi', 'public');
        }

        DataAsesi::create($input);

        return redirect()->route('asesi.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $asesi = DataAsesi::findOrFail($id);
        return view('data_asesi.edit', compact('asesi'));
    }

    public function update(Request $request, $id)
    {
        $asesi = DataAsesi::findOrFail($id);

        $request->validate([
            'nama'            => 'required|string|max:255',
            'masa_berlaku'    => 'required|date',
            'file_dokumen'    => 'nullable|mimes:pdf|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('file_dokumen')) {
            if ($asesi->file_dokumen) {
                Storage::disk('public')->delete($asesi->file_dokumen);
            }
            $input['file_dokumen'] = $request->file('file_dokumen')->store('uploads/asesi', 'public');
        }

        $asesi->update($input);

        return redirect()->route('asesi.index')->with('success', 'Data Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $asesi = DataAsesi::findOrFail($id);

        if ($asesi->file_dokumen) {
            Storage::disk('public')->delete($asesi->file_dokumen);
        }

        $asesi->delete();

        return redirect()->route('asesi.index')->with('success', 'Data Berhasil Dihapus');
    }
}