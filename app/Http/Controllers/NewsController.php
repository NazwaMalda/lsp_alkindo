<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $newss = News::all();
        return view('news.index', compact('newss'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('news.create');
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
            'judul' => 'required', 
            'gambar_1' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_2' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_1' => 'required',
            'deskripsi_2' => 'required',
            'deskripsi_3' => 'required',
            'deskripsi_4' => 'required',
            'judul_1' => 'required', 
            'gambar_3' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'gambar_4' => 'required|image|mimes:jpeg,png,jpg|max:4096',
            'deskripsi_5' => 'required',
            'deskripsi_6' => 'required',
            'deskripsi_7' => 'required',
            'deskripsi_8' => 'required',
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

        News::create($input);

        return redirect('admin/newss')->with('message', 'Data berhasil ditambahkan');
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
        $news = News::find($id);

        return view('news.edit', compact('news'));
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
            'judul' => 'required', 
            'deskripsi_1' => 'required',
            'deskripsi_2' => 'required',
            'deskripsi_3' => 'required',
            'deskripsi_4' => 'required',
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

        $news = News::find($id);

        $news->update($input);

        return redirect('admin/newss')->with('message', 'Data berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $news = News::find($id);

        $news->delete();

        return redirect('admin/newss')->with('message', 'Data berhasil dihapus');
    }
}
