@extends('layouts.app')

@section('title', 'Edit Data News')

@section('content')

<div class="container">
    <a href="/admin/newss" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('newss.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label for="judul">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul" value="{{ $news->judul }}">
                </div>
                @error('judul')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_1">Deskripsi 1</label>
                    <textarea name="deskripsi_1" cols="30" rows="4" class="form-control" placeholder="Deskripsi 1">{{ $news->deskripsi_1 }}</textarea>
                </div>
                @error('deskripsi_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_2">Deskripsi 2</label>
                    <textarea name="deskripsi_2" cols="30" rows="4" class="form-control" placeholder="Deskripsi 2">{{ $news->deskripsi_2 }}</textarea>
                </div>
                @error('deskripsi_2')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_3">Deskripsi 3</label>
                    <textarea name="deskripsi_3" cols="30" rows="4" class="form-control" placeholder="Deskripsi 3">{{ $news->deskripsi_3 }}</textarea>
                </div>
                @error('deskripsi_3')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_4">Deskripsi 4</label>
                    <textarea name="deskripsi_4" cols="30" rows="4" class="form-control" placeholder="Deskripsi 4">{{ $news->deskripsi_4 }}</textarea>
                </div>
                @error('deskripsi_4')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $news->gambar_1 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 1</label>
                    <input type="file" class="form-control" name="gambar_1">
                </div>
                @error('gambar_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $news->gambar_2 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 2</label>
                    <input type="file" class="form-control" name="gambar_2">
                </div>
                @error('gambar_2')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="judul_1">Judul 1</label>
                    <input type="text" class="form-control" name="judul_1" placeholder="Judul 1" value="{{ $news->judul_1 }}">
                </div>
                @error('judul_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_5">Deskripsi 5</label>
                    <textarea name="deskripsi_5" cols="30" rows="4" class="form-control" placeholder="Deskripsi 5">{{ $news->deskripsi_5 }}</textarea>
                </div>
                @error('deskripsi_5')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_6">Deskripsi 6</label>
                    <textarea name="deskripsi_6" cols="30" rows="4" class="form-control" placeholder="Deskripsi 6">{{ $news->deskripsi_6 }}</textarea>
                </div>
                @error('deskripsi_6')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_7">Deskripsi 7</label>
                    <textarea name="deskripsi_7" cols="30" rows="4" class="form-control" placeholder="Deskripsi 7">{{ $news->deskripsi_7 }}</textarea>
                </div>
                @error('deskripsi_7')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="deskripsi_8">Deskripsi 8</label>
                    <textarea name="deskripsi_8" cols="30" rows="4" class="form-control" placeholder="Deskripsi 8">{{ $news->deskripsi_8 }}</textarea>
                </div>
                @error('deskripsi_8')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $news->gambar_3 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 3</label>
                    <input type="file" class="form-control" name="gambar_3">
                </div>
                @error('gambar_3')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $news->gambar_4 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 4</label>
                    <input type="file" class="form-control" name="gambar_4">
                </div>
                @error('gambar_4')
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
