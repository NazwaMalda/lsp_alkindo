<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $galeris = Galeri::all();

        return view('galeri.index', compact('galeris'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('galeri.create');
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
            'gambar_1' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_2' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_3' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_4' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_5' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_6' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_7' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_8' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_9' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_10' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_11' => 'required|image|mimes:jpeg,png,jpg|max:4096',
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

        if ($image = $request->file('gambar_3')) {
            $destinationPath = 'gambar_3/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_3'] = $imageName;
        }

        if ($image = $request->file('gambar_4')) {
            $destinationPath = 'gambar_4/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_4'] = $imageName;
        }

        if ($image = $request->file('gambar_5')) {
            $destinationPath = 'gambar_5/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_5'] = $imageName;
        }

        if ($image = $request->file('gambar_6')) {
            $destinationPath = 'gambar_6/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_6'] = $imageName;
        }

        if ($image = $request->file('gambar_7')) {
            $destinationPath = 'gambar_7/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_7'] = $imageName;
        }

        if ($image = $request->file('gambar_8')) {
            $destinationPath = 'gambar_8/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_8'] = $imageName;
        }

        if ($image = $request->file('gambar_9')) {
            $destinationPath = 'gambar_9/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_9'] = $imageName;
        }

        if ($image = $request->file('gambar_10')) {
            $destinationPath = 'gambar_10/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_10'] = $imageName;
        }

        if ($image = $request->file('gambar_11')) {
            $destinationPath = 'gambar_11/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_11'] = $imageName;
        }

        Galeri::create($input);

        return redirect('admin/galeris')->with('message', 'Data berhasil ditambahkan');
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
        $galeri = Galeri::find($id);

        return view('galeri.edit', compact('galeri'));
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

        if ($image = $request->file('gambar_3')) {
            $destinationPath = 'gambar_3/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_3'] = $imageName;
        }

        if ($image = $request->file('gambar_4')) {
            $destinationPath = 'gambar_4/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_4'] = $imageName;
        }

        if ($image = $request->file('gambar_5')) {
            $destinationPath = 'gambar_5/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_5'] = $imageName;
        }

        if ($image = $request->file('gambar_6')) {
            $destinationPath = 'gambar_6/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_6'] = $imageName;
        }

        if ($image = $request->file('gambar_7')) {
            $destinationPath = 'gambar_7/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_7'] = $imageName;
        }

        if ($image = $request->file('gambar_8')) {
            $destinationPath = 'gambar_8/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_8'] = $imageName;
        }

        if ($image = $request->file('gambar_9')) {
            $destinationPath = 'gambar_9/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_9'] = $imageName;
        }

        if ($image = $request->file('gambar_10')) {
            $destinationPath = 'gambar_10/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_10'] = $imageName;
        }

        if ($image = $request->file('gambar_11')) {
            $destinationPath = 'gambar_11/';
            $imageName = $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $input['gambar_11'] = $imageName;
        }

        $galeri = Galeri::find($id);

        $galeri->update($input);

        return redirect('admin/galeris')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $galeri = Galeri::find($id);

        $galeri->delete();

        return redirect('admin/galeris')->with('message', 'Data berhasil dihapus');
    }
}
