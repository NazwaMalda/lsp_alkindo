@extends('layouts.app')

@section('title', 'Tambah Data Prosedur')

@section('content')

<div class="container">
    <a href="/admin/prosedurs" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('prosedurs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="">Title</label>
                    <textarea name="title" id="" cols="30" rows="5" class="form-control" placeholder="Title"></textarea>
                </div>
                @error('title')
                <small style="color:red">{{ $message }}</small>
                @enderror
                
                <div class="form-group">
                    <label for="">Sub Judul</label>
                    <textarea name="subjudul" id="" cols="30" rows="5" class="form-control" placeholder="Sub Judul"></textarea>
                </div>
                @error('subjudul')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                </div>
                @error('gambar')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Sub Judul 1</label>
                    <textarea name="subjudul_1" id="" cols="30" rows="5" class="form-control" placeholder="Sub Judul 1"></textarea>
                </div>
                @error('subjudul_1')
                <small style="color:red">{{ $message }}</small>
                @enderror
                
                <div class="form-group">
                    <label for="">Gambar 2</label>
                    <input type="file" class="form-control" name="gambar_2">
                </div>
                @error('gambar_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
