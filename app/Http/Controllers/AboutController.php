<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $abouts = About::all();

        return view('about.index', compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('about.create');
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
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_1' => 'required', 
            'deskripsi_2' => 'required', 
            'deskripsi_3' => 'required', 
            'deskripsi_4' => 'required', 
            'deskripsi_5' => 'required', 
            'deskripsi_6' => 'required', 
            'deskripsi_7' => 'required', 
            'deskripsi_8' => 'required', 
        ]);

        $input = $request->all();

        if ($image = $request->file('gambar')) {
            $destinationPath = 'gambar/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar'] = $imageName;
        }

        About::create($input);

        return redirect('admin/abouts')->with('message', 'Data berhasil ditambahkan');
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
        $about = About::find($id);

        return view('about.edit', compact('about'));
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
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_1' => 'required', 
            'deskripsi_2' => 'required', 
            'deskripsi_3' => 'required', 
            'deskripsi_4' => 'required', 
            'deskripsi_5' => 'required', 
            'deskripsi_6' => 'required', 
            'deskripsi_7' => 'required', 
            'deskripsi_8' => 'required', 
        ]);

        $input = $request->all();

        if ($image = $request->file('gambar')) {
            $destinationPath = 'gambar/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar'] = $imageName;
        }

        $about = About::find($id);

        $about->update($input);

        return redirect('admin/abouts')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $about = About::find($id);

        $about->delete();

        return redirect('admin/abouts')->with('message', 'Data berhasil dihapus');
    }
}
