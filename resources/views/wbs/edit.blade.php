@extends('layouts.app')

@section('title', 'Edit Data Whistle Blowing System')

@section('content')

<div class="container">
    <a href="/admin/wbss" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('wbss.update', $wbs->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" class="form-control" name="nama" placeholder="Nama" value="{{ $wbs->nama }}">
                </div>
                @error('nama')
                <small style="color:red">{{$message}}</small>
                @enderror
                
                <div class="form-group">
                    <label for="deksripsi">Deksripsi</label>
                    <textarea name="deksripsi" cols="30" rows="4" class="form-control" placeholder="Deksripsi">{{ $wbs->deksripsi }}</textarea>
                </div>
                @error('deksripsi')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="materi" class="float-left">Materi </label>
                    <input class="form-control @error('file') is-invalid @enderror" type="file" id="materi" name="materi">
                    <span class="float-left font-italic form-control-sm" style="font-size: 10px">Upload 1 file yang didukung: PDF. Maks 20 MB.</span>
                    @error('materi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <input type="hidden" name="materi_lama" value="{{ $data_dokumen->materi }}">
                </div>

                <div class="form-group">
                    <label for="gambar" class="float-left">Gambar </label>
                    <input class="form-control @error('file') is-invalid @enderror" type="file" id="gambar" name="gambar">
                    <span class="float-left font-italic form-control-sm" style="font-size: 10px">Upload 1 file yang didukung: jpeg,png,jpg. Maks 20 MB.</span>
                    @error('gambar')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <input type="hidden" name="materi_lama" value="{{ $data_dokumen->materi }}">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
