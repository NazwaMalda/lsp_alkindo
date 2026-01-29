@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Asesi Sertifikasi</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('asesi.create') }}" class="btn btn-primary mb-3">+ Tambah Data</a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead style="background-color: #2c5da7; color: white;">
                        <tr class="text-center">
                            <th>No</th>
                            <th>NAMA</th>
                            <th>KLASIFIKASI</th>
                            <th>SUBKLASIFIKASI</th>
                            <th>SKEMA (JABKER)</th>
                            <th>JENJANG</th>
                            <th>MASA BERLAKU</th>
                            {{-- <th>FILE</th> --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataAsesi as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->klasifikasi }}</td>
                            <td>{{ $item->subklasifikasi }}</td>
                            <td>{{ $item->skema_jabker }}</td>
                            <td class="text-center">{{ $item->jenjang }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->masa_berlaku)->format('d-m-Y') }}</td>
                            {{-- <td class="text-center">
                                @if($item->file_dokumen)
                                    <a href="{{ asset('storage/'.$item->file_dokumen) }}" class="text-danger font-weight-bold" target="_blank">Download</a>
                                @else
                                    -
                                @endif
                            </td> --}}
                            <td class="text-center">
                                <form action="{{ route('asesi.destroy', $item->id) }}" method="POST">
                                    <a href="{{ route('asesi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection