@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4 fw-bold">Edit Surat Keputusan (SK)</h4>

    <form action="{{ route('admin.sks.update', $sk->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ $sk->keterangan }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tujuan</label>
            <input type="text" name="tujuan" class="form-control" value="{{ $sk->tujuan }}" required>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('admin.sks.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection