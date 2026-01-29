@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Edit Data Asesi: {{ $asesi->nama }}</div>
        <div class="card-body">
            <form action="{{ route('asesi.update', $asesi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ $asesi->nama }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Klasifikasi</label>
                        <input type="text" name="klasifikasi" class="form-control" value="{{ $asesi->klasifikasi }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Subklasifikasi</label>
                        <input type="text" name="subklasifikasi" class="form-control" value="{{ $asesi->subklasifikasi }}" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label>Skema (Jabatan Kerja)</label>
                    <input type="text" name="skema_jabker" class="form-control" value="{{ $asesi->skema_jabker }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Jenjang</label>
                        <input type="number" name="jenjang" class="form-control" value="{{ $asesi->jenjang }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Masa Berlaku</label>
                        <input type="date" name="masa_berlaku" class="form-control" value="{{ $asesi->masa_berlaku }}" required>
                    </div>
                </div>

                {{-- <div class="form-group mb-3">
                    <label>File Sertifikat Baru (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" name="file_dokumen" class="form-control">
                    @if($asesi->file_dokumen)
                        <small class="text-muted">File saat ini: <a href="{{ asset('storage/'.$asesi->file_dokumen) }}" target="_blank">Lihat Dokumen</a></small>
                    @endif
                </div> --}}

                <div class="mt-4">
                    <a href="{{ route('asesi.index') }}" class="btn btn-danger">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection