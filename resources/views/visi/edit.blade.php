@extends('layouts.app')

@section('title', 'Edit Data Visi')

@section('content')

<div class="container">
    <a href="/admin/visis" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('visis.update', $visi->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="judul_1">Judul 1</label>
                    <input type="text" class="form-control" name="judul_1" placeholder="Judul 1" value="{{ $visi->judul_1 }}">
                </div>
                @error('judul_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_1">Deskripsi 1</label>
                    <textarea name="deskripsi_1" cols="30" rows="4" class="form-control" placeholder="Deskripsi 1">{{ $visi->deskripsi_1 }}</textarea>
                </div>
                @error('deskripsi_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="judul_2">Judul 2</label>
                    <input type="text" class="form-control" name="judul_2" placeholder="Judul 2" value="{{ $visi->judul_2 }}">
                </div>
                @error('judul_2')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_2">Deskripsi 2</label>
                    <textarea name="deskripsi_2" cols="30" rows="4" class="form-control" placeholder="Deskripsi 2">{{ $visi->deskripsi_2 }}</textarea>
                </div>
                @error('deskripsi_2')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_3">Deskripsi 3</label>
                    <textarea name="deskripsi_3" cols="30" rows="4" class="form-control" placeholder="Deskripsi 3">{{ $visi->deskripsi_3 }}</textarea>
                </div>
                @error('deskripsi_')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_4">Deskripsi 4</label>
                    <textarea name="deskripsi_4" cols="30" rows="4" class="form-control" placeholder="Deskripsi 4">{{ $visi->deskripsi_4 }}</textarea>
                </div>
                @error('deskripsi_4')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_5">Deskripsi 5</label>
                    <textarea name="deskripsi_5" cols="30" rows="4" class="form-control" placeholder="Deskripsi 5">{{ $visi->deskripsi_5 }}</textarea>
                </div>
                @error('deskripsi_5')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_6">Deskripsi 6</label>
                    <textarea name="deskripsi_6" cols="30" rows="4" class="form-control" placeholder="Deskripsi 6">{{ $visi->deskripsi_6 }}</textarea>
                </div>
                @error('deskripsi_6')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="judul_3">Judul 3</label>
                    <input type="text" class="form-control" name="judul_3" placeholder="Judul 3" value="{{ $visi->judul_3 }}">
                </div>
                @error('judul_3')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_7">Deskripsi 7</label>
                    <textarea name="deskripsi_7" cols="30" rows="4" class="form-control" placeholder="Deskripsi 7">{{ $visi->deskripsi_7 }}</textarea>
                </div>
                @error('deskripsi_7')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
