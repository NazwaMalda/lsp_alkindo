<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use Illuminate\Http\Request;

class BisnisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $biniss = Bisnis::all();
        return view('bisnis.index', compact('biniss'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('bisnis.create');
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

        Bisnis::create($input);

        return redirect('admin/biniss')->with('message', 'Data berhasil ditambahkan');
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
        $bisnis = Bisnis::find($id);

        return view('bisnis.edit', compact('bisnis'));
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

        $bisnis = Bisnis::find($id);

        $bisnis->update($input);

        return redirect('admin/biniss')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bisnis = Bisnis::find($id);

        $bisnis->delete();

        return redirect('admin/biniss')->with('message', 'Data berhasil dihapus');
    }
}
