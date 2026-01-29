<?php

namespace App\Http\Controllers;

use App\Models\Visi;
use Illuminate\Http\Request;

class VisiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $visis = Visi::all();
        return view('visi.index', compact('visis'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('visi.create');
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
            'judul_1' => 'required', 
            'deskripsi_1' => 'required', 
            'judul_2' => 'required',
            'deskripsi_2' => 'required',
            'deskripsi_3' => 'required',
            'deskripsi_4' => 'required',
            'deskripsi_5' => 'required',
            'deskripsi_6' => 'required',
            'judul_3' => 'required',
            'deskripsi_7' => 'required',
        ]);

        $input = $request->all();

        Visi::create($input);

        return redirect('admin/visis')->with('message', 'Data berhasil ditambahkan');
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
    public function edit(Visi $visi)
    {
        return view('visi.edit', compact('visi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Visi $visi)
    {
        $request->validate([
            'judul_1' => 'required', 
            'deskripsi_1' => 'required', 
            'judul_2' => 'required',
            'deskripsi_2' => 'required',
            'deskripsi_3' => 'required',
            'deskripsi_4' => 'required',
            'deskripsi_5' => 'required',
            'deskripsi_6' => 'required',
            'judul_3' => 'required',
            'deskripsi_7' => 'required',
        ]);

        $input = $request->all();

        $visi->update($input);

        return redirect('admin/visis')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Visi $visi)
    {
        $visi->delete();

        return redirect('admin/visis')->with('message', 'Data berhasil dihapus');
    }
}
