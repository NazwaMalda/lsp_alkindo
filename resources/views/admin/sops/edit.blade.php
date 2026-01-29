@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4 fw-bold">Edit SOP</h4>

    <form action="{{ route('admin.sops.update', $sop->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ $sop->keterangan }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tujuan</label>
            <input type="text" name="tujuan" class="form-control" value="{{ $sop->tujuan }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ruang Lingkup</label>
            <input type="text" name="ruang_lingkup" class="form-control" value="{{ $sop->ruang_lingkup }}" required>
        </div>
        <div class="text-end">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('admin.sops.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
