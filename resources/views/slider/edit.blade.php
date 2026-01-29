@extends('layouts.app')

@section('title', 'Edit Slider')

@section('content')

<div class="container">
    <a href="/admin/sliders" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="judul">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul slider" value="{{ $slider->judul }}">
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subjudul">Sub Judul</label>
                    <input type="text" class="form-control" name="subjudul" placeholder="Sub judul slider" value="{{ $slider->subjudul }}">
                    @error('subjudul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" placeholder="Deskripsi slider">{{ $slider->deskripsi }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="urutan">Urutan</label>
                    <input type="number" class="form-control" name="urutan" placeholder="Urutan tampil" value="{{ $slider->urutan }}">
                    @error('urutan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Gambar Saat Ini</label><br>
                    <img src="/sliders/{{ $slider->image }}" alt="{{ $slider->judul }}" class="img-fluid mb-2" width="200">
                </div>

                <div class="form-group">
                    <label for="image">Gambar Baru (kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" class="form-control" name="image" accept="image/*">
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="status" value="1" {{ $slider->status ? 'checked' : '' }}>
                        <label class="form-check-label">Aktif</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Update Slider</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection