@extends('layouts.app')

@section('title', 'Edit Data Kontak Kami')

@section('content')

<div class="container">
    <a href="/admin/contacts" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('contacts.update', $contact->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Alamat</label>
                    <textarea name="alamat" id="" cols="30" rows="5" class="form-control" placeholder="Alamat">{{ $contact->alamat }}</textarea>
                </div>
                @error('alamat')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Email</label>
                    <textarea name="email" id="" cols="30" rows="5" class="form-control" placeholder="Email">{{ $contact->email }}</textarea>
                </div>
                @error('email')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Telepon</label>
                    <textarea name="telepon" id="" cols="30" rows="5" class="form-control" placeholder="Telepon">{{ $contact->telepon }}</textarea>
                </div>
                @error('telepon')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Maps</label>
                    <textarea name="maps" id="" cols="30" rows="5" class="form-control" placeholder="Maps">{{ $contact->maps }}</textarea>
                </div>
                @error('maps')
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
