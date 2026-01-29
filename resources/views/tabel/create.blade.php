@extends('layouts.app')

@section('title', 'Tambah Data Tabel')

@section('content')

<div class="container">
    <a href="/admin/tabels" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('tabels.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="">Angka 1</label>
                    <textarea name="angka_1" id="" cols="30" rows="5" class="form-control" placeholder="Angka 1"></textarea>
                </div>
                @error('angka_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Angka 2</label>
                    <textarea name="angka_2" id="" cols="30" rows="5" class="form-control" placeholder="Angka 2"></textarea>
                </div>
                @error('angka_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Angka 3</label>
                    <textarea name="angka_3" id="" cols="30" rows="5" class="form-control" placeholder="Angka 3"></textarea>
                </div>
                @error('angka_3')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Angka 4</label>
                    <textarea name="angka_4" id="" cols="30" rows="5" class="form-control" placeholder="Angka 4"></textarea>
                </div>
                @error('angka_4')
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
