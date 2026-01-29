@extends('layouts.app')

@section('title', 'Tambah Slider')

@section('content')

<div class="container">
    <a href="/admin/sliders" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul slider" value="{{ old('judul') }}">
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subjudul">Sub Judul</label>
                    <input type="text" class="form-control" name="subjudul" placeholder="Sub judul slider" value="{{ old('subjudul') }}">
                    @error('subjudul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" placeholder="Deskripsi slider">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="urutan">Urutan</label>
                    <input type="number" class="form-control" name="urutan" placeholder="Urutan tampil" value="{{ old('urutan') }}">
                    @error('urutan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Gambar Slider</label>
                    <input type="file" class="form-control" name="image" accept="image/*">
                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Simpan Slider</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection