@extends('layouts.app')

@section('title', 'Edit Data Tabel')

@section('content')

<div class="container">
    <a href="/admin/tabels" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('tabels.update', $tabel->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">angka 1</label>
                    <textarea name="angka_1" id="" cols="30" rows="5" class="form-control" placeholder="angka 1">{{ $tabel->angka_1 }}</textarea>
                </div>
                @error('angka_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">angka 2</label>
                    <textarea name="angka_2" id="" cols="30" rows="5" class="form-control" placeholder="angka 2">{{ $tabel->angka_2 }}</textarea>
                </div>
                @error('angka_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">angka 3</label>
                    <textarea name="angka_3" id="" cols="30" rows="5" class="form-control" placeholder="angka 3">{{ $tabel->angka_3 }}</textarea>
                </div>
                @error('angka_3')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">angka 4</label>
                    <textarea name="angka_4" id="" cols="30" rows="5" class="form-control" placeholder="angka 4">{{ $tabel->angka_4 }}</textarea>
                </div>
                @error('angka_4')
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
