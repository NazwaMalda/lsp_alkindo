@extends('layouts.app')

@section('title', 'Data Client')

@section('content')

<div class="container">
    <a href="/admin/clients" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <img src="/image/{{ $client->image }}" alt="" class="img-fluid">
                <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="image">
                </div>
                @error('image')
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
