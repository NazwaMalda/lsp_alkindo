@extends('layouts.app')

@section('title', 'Edit Data Perusahaan')

@section('content')

<div class="container">
    <a href="/admin/perusahaans" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('perusahaans.update', $perusahaan->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Deskripsi 1</label>
                    <textarea name="deskripsi_1" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 1">{{ $perusahaan->deskripsi_1 }}</textarea>
                </div>
                @error('deskripsi_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($perusahaan->gambar_1)
                    <div class="form-group">
                        <label for="">Gambar 1</label>
                        <img src="/image/{{ $perusahaan->gambar_1 }}" alt="" class="img-fluid" width="150">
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
                    <label for="">Deskripsi 2</label>
                    <textarea name="deskripsi_2" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 2">{{ $perusahaan->deskripsi_2 }}</textarea>
                </div>
                @error('deskripsi_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($perusahaan->gambar_2)
                    <div class="form-group">
                        <label for="">Gambar 2</label>
                        <img src="/image/{{ $perusahaan->gambar_2 }}" alt="" class="img-fluid" width="150">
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
