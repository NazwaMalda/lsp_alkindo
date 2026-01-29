<?php

namespace App\Http\Controllers;

use App\Models\Wbs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WbsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $wbss = Wbs::all();
        return view('wbs.index', compact('wbss'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $wbss = Wbs::all(); // ambil semua data
        return view('wbs.create', compact('wbss'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'deksripsi' => 'required',
            'materi' => 'required|mimes:pdf|max:4096',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $input = $request->all();

        if ($request->hasFile('materi')) {
            $file = $request->file('materi');
            $filename = time().'_'.$file->getClientOriginalName();
            // Simpan ke storage/app/public/materi
            $file->storeAs('public/materi', $filename);
            // Simpan path relatif untuk database
            $input['materi'] = 'materi/'.$filename;
        }

        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->storeAs('public/gambar', $imageName);
            $input['gambar'] = 'gambar/'.$imageName;
        }

        Wbs::create($input);

        return redirect('admin/wbss')->with('message', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Not used in this controller
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $wbs = Wbs::find($id);

        return view('wbs.edit', compact('wbs'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'deksripsi' => 'required',
            'materi' => 'nullable|mimes:pdf|max:4096',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);
        
        $input = $request->all();

        if ($request->hasFile('materi')) {
            $file = $request->file('materi');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/materi', $filename);
            $input['materi'] = 'materi/'.$filename;
        }

        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->storeAs('public/gambar', $imageName);
            $input['gambar'] = 'gambar/'.$imageName;
        }

        $wbs = Wbs::find($id);

        $wbs->update($input);

        return redirect('admin/wbss')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $wbs = Wbs::find($id);

        $wbs->delete();

        return redirect('admin/wbss')->with('message', 'Data berhasil dihapus');
    }
}
