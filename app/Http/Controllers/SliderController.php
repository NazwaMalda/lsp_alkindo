<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('urutan', 'asc')->get();
        return view('slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'subjudul' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'image' => 'required|image|max:20000',
            'urutan' => 'required|integer',
        ]);

        $input = $request->all();

        if ($image = $request->file('image')) {
            $destinationPath = 'sliders/';
            $imageName = date('YmdHis') . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);
            $input['image'] = $imageName;
        }

        Slider::create($input);

        return redirect('admin/sliders')->with('message', 'Slider berhasil ditambahkan');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string',
            'subjudul' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|max:20000',
            'urutan' => 'required|integer',
        ]);

        $slider = Slider::findOrFail($id);
        $input = $request->all();

        if ($image = $request->file('image')) {
            // Hapus gambar lama jika ada
            if ($slider->image && file_exists(public_path('sliders/' . $slider->image))) {
                unlink(public_path('sliders/' . $slider->image));
            }
            
            $destinationPath = 'sliders/';
            $imageName = date('YmdHis') . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);
            $input['image'] = $imageName;
        } else {
            unset($input['image']);
        }

        $slider->update($input);

        return redirect('admin/sliders')->with('message', 'Slider berhasil diupdate');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        
        // Hapus gambar
        if ($slider->image && file_exists(public_path('sliders/' . $slider->image))) {
            unlink(public_path('sliders/' . $slider->image));
        }
        
        $slider->delete();

        return redirect('admin/sliders')->with('message', 'Slider berhasil dihapus');
    }
}