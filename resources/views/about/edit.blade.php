@extends('layouts.app')

@section('title', 'Edit Data Sekilas LSP ALKINDO')

@section('content')

<div class="container">
    <a href="/admin/abouts" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('abouts.update', $about->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Deskripsi 1</label>
                    <textarea name="deskripsi_1" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 1">{{ $about->deskripsi_1 }}</textarea>
                </div>
                @error('deskripsi_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 2</label>
                    <textarea name="deskripsi_2" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 2">{{ $about->deskripsi_2 }}</textarea>
                </div>
                @error('deskripsi_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 3</label>
                    <textarea name="deskripsi_3" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 3">{{ $about->deskripsi_3 }}</textarea>
                </div>
                @error('deskripsi_3')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 4</label>
                    <textarea name="deskripsi_4" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 4">{{ $about->deskripsi_4 }}</textarea>
                </div>
                @error('deskripsi_4')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 5</label>
                    <textarea name="deskripsi_5" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 5">{{ $about->deskripsi_5 }}</textarea>
                </div>
                @error('deskripsi_5')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 6</label>
                    <textarea name="deskripsi_6" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 6">{{ $about->deskripsi_6 }}</textarea>
                </div>
                @error('deskripsi_6')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 7</label>
                    <textarea name="deskripsi_7" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 7">{{ $about->deskripsi_7 }}</textarea>
                </div>
                @error('deskripsi_7')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 8</label>
                    <textarea name="deskripsi_8" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 8">{{ $about->deskripsi_8 }}</textarea>
                </div>
                @error('deskripsi_8')
                <small style="color:red">{{ $message }}</small>
                @enderror

                @if ($about->gambar)
                    <div class="form-group">
                        <label for="">Gambar</label>
                        <img src="/image/{{ $about->gambar }}" alt="" class="img-fluid" width="150">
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
