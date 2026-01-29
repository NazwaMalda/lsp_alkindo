@extends('layouts.app')

@section('title', 'Edit Data Prosedur')

@section('content')

<div class="container">
    <a href="/admin/prosedurs" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('prosedurs.update', $prosedur->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Title</label>
                    <textarea name="title" id="" cols="30" rows="5" class="form-control" placeholder="Title">{{ $prosedur->title }}</textarea>
                </div>
                @error('title')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($prosedur->gambar)
                    <div class="form-group">
                        <label for="">Gambar</label>
                        <img src="/image/{{ $prosedur->gambar }}" alt="" class="img-fluid" width="150">
                    </div>
                @endif
                <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                </div>
                @error('gambar')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Sub Judul</label>
                    <textarea name="subjudul" id="" cols="30" rows="5" class="form-control" placeholder="Sub Judul">{{ $prosedur->subjudul }}</textarea>
                </div>
                @error('subjudul')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($prosedur->gambar_1)
                    <div class="form-group">
                        <label for="">Gambar 1</label>
                        <img src="/image/{{ $prosedur->gambar_1 }}" alt="" class="img-fluid" width="150">
                    </div>
                @endif
                <div class="form-group">
                    <label for="">Gambar 1</label>
                    <input type="file" class="form-control" name="gambar_1">
                </div>
                @error('gambar_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Sub Judul 1</label>
                    <textarea name="subjudul_1" id="" cols="30" rows="5" class="form-control" placeholder="Sub Judul 1">{{ $prosedur->subjudul_1 }}</textarea>
                </div>
                @error('subjudul_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($prosedur->gambar_2)
                    <div class="form-group">
                        <label for="">Gambar 2</label>
                        <img src="/image/{{ $prosedur->gambar_2 }}" alt="" class="img-fluid" width="150">
                    </div>
                @endif
                <div class="form-group">
                    <label for="">Gambar 2</label>
                    <input type="file" class="form-control" name="gambar_2">
                </div>
                @error('gambar_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
