@extends('layouts.app')

@section('title', 'Tambah Data Sekilas LSP ALKINDO')

@section('content')

<div class="container">
    <a href="/admin/abouts" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('abouts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="">Deskripsi 1</label>
                    <textarea name="deskripsi_1" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 1"></textarea>
                </div>
                @error('deskripsi_1')
                <small style="color:red">{{ $message }}</small>
                @enderror
                
                <div class="form-group">
                    <label for="">Deskripsi 2</label>
                    <textarea name="deskripsi_2" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 2"></textarea>
                </div>
                @error('deskripsi_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 3</label>
                    <textarea name="deskripsi_3" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 3"></textarea>
                </div>
                @error('deskripsi_3')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 4</label>
                    <textarea name="deskripsi_4" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 4"></textarea>
                </div>
                @error('deskripsi_4')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 5</label>
                    <textarea name="deskripsi_5" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 5"></textarea>
                </div>
                @error('deskripsi_5')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 6</label>
                    <textarea name="deskripsi_6" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 6"></textarea>
                </div>
                @error('deskripsi_6')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 7</label>
                    <textarea name="deskripsi_7" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 7"></textarea>
                </div>
                @error('deskripsi_7')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi 8</label>
                    <textarea name="deskripsi_8" id="" cols="30" rows="5" class="form-control" placeholder="Deskripsi 8"></textarea>
                </div>
                @error('deskripsi_8')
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
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
