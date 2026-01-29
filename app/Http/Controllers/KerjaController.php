<?php

namespace App\Http\Controllers;

use App\Models\Kerjas;
use Illuminate\Http\Request;

class KerjasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kerjass = Kerja::all();
        return view('kerja.index', compact('kerjass'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('kerja.create');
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
            'deksripsi' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'materi' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $input = $request->all();

        if ($image = $request->file('materi')) {
            $destinationPath = 'materi/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['materi'] = $imageName;
        }

        Kerja::create($input);

        return redirect('admin/kerjass')->with('message', 'Data berhasil ditambahkan');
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
        $kerja = Kerja::find($id);

        return view('kerja.edit', compact('kerja'));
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
            'deskripsi' => 'required',
            'materi' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);
        
        $input = $request->all();

        if ($image = $request->file('materi')) {
            $destinationPath = 'materi/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['materi'] = $imageName;
        }

        $kerja = Kerja::find($id);

        $kerja->update($input);

        return redirect('admin/kerjass')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kerja = Kerja::find($id);

        $kerja->delete();

        return redirect('admin/kerjass')->with('message', 'Data berhasil dihapus');
    }
}
