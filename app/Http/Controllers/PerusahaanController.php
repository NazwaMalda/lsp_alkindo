<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $perusahaans = Perusahaan::all();

        return view('perusahaan.index', compact('perusahaans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('perusahaan.create');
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
            'gambar_1' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_1' => 'required', 
            'gambar_2' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_2' => 'required',
        ]);

        $input = $request->all();

        if ($image = $request->file('gambar_1')) {
            $destinationPath = 'gambar_1/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_1'] = $imageName;
        }

        if ($image = $request->file('gambar_2')) {
            $destinationPath = 'gambar_2/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_2'] = $imageName;
        }

        Perusahaan::create($input);

        return redirect('admin/perusahaans')->with('message', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $perusahaan = Perusahaan::find($id);

        return view('perusahaan.edit', compact('perusahaan'));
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
            'deskripsi_1' => 'required', 
            'deskripsi_2' => 'required',
        ]);

        $input = $request->all();

        if ($image = $request->file('gambar_1')) {
            $destinationPath = 'gambar_1/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_1'] = $imageName;
        }

        if ($image = $request->file('gambar_2')) {
            $destinationPath = 'gambar_2/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_2'] = $imageName;
        }

        $perusahaan = Perusahaan::find($id);

        $perusahaan->update($input);

        return redirect('admin/perusahaans')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $perusahaan = Perusahaan::find($id);

        $perusahaan->delete();

        return redirect('admin/perusahaans')->with('message', 'Data berhasil dihapus');
    }
}
