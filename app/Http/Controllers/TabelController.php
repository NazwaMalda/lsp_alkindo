<?php

namespace App\Http\Controllers;

use App\Models\Tabel;
use Illuminate\Http\Request;

class TabelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tabels = Tabel::all();

        return view('tabel.index', compact('tabels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tabel.create');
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
            'angka_1' => 'required', 
            'angka_2' => 'required', 
            'angka_3' => 'required', 
            'angka_4' => 'required', 
        ]);

        $input = $request->all();

        Tabel::create($input);

        return redirect('admin/tabels')->with('message', 'Data berhasil ditambahkan');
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
        $tabel = Tabel::find($id);

        return view('tabel.edit', compact('tabel'));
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
            'angka_1' => 'required', 
            'angka_2' => 'required', 
            'angka_3' => 'required', 
            'angka_4' => 'required', 
        ]);


        $input = $request->all();

        $tabel = Tabel::find($id);

        $tabel->update($input);

        return redirect('admin/tabels')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tabel = Tabel::find($id);

        $tabel->delete();

        return redirect('admin/tabels')->with('message', 'Data berhasil dihapus');
    }
}
