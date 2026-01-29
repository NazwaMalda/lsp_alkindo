<?php

namespace App\Http\Controllers;

use App\Models\Prosedur;
use Illuminate\Http\Request;

class ProsedurController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $prosedurs = Prosedur::all();

        return view('prosedur.index', compact('prosedurs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('prosedur.create');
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
            'title' => 'required', 
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'subjudul' => 'required', 
            'gambar_1' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'subjudul_1' => 'required', 
            'gambar_2' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $input = $request->all();

        if ($image = $request->file('gambar')) {
            $destinationPath = 'gambar/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar'] = $imageName;
        }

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

        Prosedur::create($input);

        return redirect('admin/prosedurs')->with('message', 'Data berhasil ditambahkan');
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
        $prosedur = Prosedur::find($id);

        return view('prosedur.edit', compact('prosedur'));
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
        $input = $request->all();

        if ($image = $request->file('gambar')) {
            $destinationPath = 'gambar/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar'] = $imageName;
        }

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

        $prosedur = Prosedur::find($id);

        $prosedur->update($input);

        return redirect('admin/prosedurs')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $prosedur = Prosedur::find($id);

        $prosedur->delete();

        return redirect('admin/prosedurs')->with('message', 'Data berhasil dihapus');
    }
}
