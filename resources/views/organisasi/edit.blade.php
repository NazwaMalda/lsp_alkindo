@extends('layouts.app')

@section('title', 'Edit Data Struktur Organisasi')

@section('content')

<div class="container">
    <a href="/admin/organisasis" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('organisasis.update', $organisasi->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Title</label>
                    <textarea name="title" id="" cols="30" rows="5" class="form-control" placeholder="Title">{{ $organisasi->title }}</textarea>
                </div>
                @error('title')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($organisasi->gambar)
                    <div class="form-group">
                        <label for="">Gambar</label>
                        <img src="/image/{{ $organisasi->gambar }}" alt="" class="img-fluid" width="150">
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
                    <button type="submit" class="btn btn-primary btn-block">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
