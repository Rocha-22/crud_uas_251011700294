@extends('layouts.app')

@section('title', 'Detail Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Data Event</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('events.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                @if($event->gambar && file_exists(public_path('storage/' . $event->gambar)))
                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_event }}" class="img-fluid rounded border">
                @else
                    <div class="bg-light border rounded p-5 text-center text-muted">Tidak ada gambar</div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th style="width: 200px;">ID Event</th>
                        <td>{{ $event->id_event }}</td>
                    </tr>
                    <tr>
                        <th>Nama Event</th>
                        <td>{{ $event->nama_event }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tempat</th>
                        <td>{{ $event->tempat }}</td>
                    </tr>
                    <tr>
                        <th>Penanggung Jawab</th>
                        <td>{{ $event->penanggung_jawab }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection