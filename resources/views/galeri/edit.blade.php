@extends('layouts.app')

@section('title', 'Data Gallery')

@section('content')

<div class="container">
    <a href="/admin/galeris" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('galeris.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <img src="/image/{{ $galeri->gambar }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                </div>
                @error('gambar')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_1 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 1</label>
                    <input type="file" class="form-control" name="gambar_1">
                </div>
                @error('gambar_1')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_2 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 2</label>
                    <input type="file" class="form-control" name="gambar_2">
                </div>
                @error('gambar_2')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_3 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 3</label>
                    <input type="file" class="form-control" name="gambar_3">
                </div>
                @error('gambar_3')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_4 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 4</label>
                    <input type="file" class="form-control" name="gambar_4">
                </div>
                @error('gambar_4')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_5 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 5</label>
                    <input type="file" class="form-control" name="gambar_5">
                </div>
                @error('gambar_5')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_6 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 6</label>
                    <input type="file" class="form-control" name="gambar_6">
                </div>
                @error('gambar_6')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_7 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 7</label>
                    <input type="file" class="form-control" name="gambar_7">
                </div>
                @error('gambar_7')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_8 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 8</label>
                    <input type="file" class="form-control" name="gambar_8">
                </div>
                @error('gambar_8')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_9 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 9</label>
                    <input type="file" class="form-control" name="gambar_9">
                </div>
                @error('gambar_9')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_10 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 10</label>
                    <input type="file" class="form-control" name="gambar_10">
                </div>
                @error('gambar_10')
                <small style="color:red">{{$message}}</small>
                @enderror

                <img src="/image/{{ $galeri->gambar_11 }}" alt="" class="img-fluid" width="150">
                <div class="form-group">
                    <label for="">Gambar 11</label>
                    <input type="file" class="form-control" name="gambar_11">
                </div>
                @error('gambar_11')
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
