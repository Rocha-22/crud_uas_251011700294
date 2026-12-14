@extends('layouts.app')

@section('title', 'Edit Data Event')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Data Event</h3>
    <a href="{{ route('events.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali inputan kamu:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_event" class="form-label">ID Event</label>
                    <input type="text" name="id_event" id="id_event" value="{{ old('id_event', $event->id_event) }}"
                           class="form-control @error('id_event') is-invalid @enderror">
                    @error('id_event')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="gambar" class="form-label">Gambar (Kosongkan jika tidak diganti)</label>
                    <input type="file" name="gambar" id="gambar"
                           class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($event->gambar && file_exists(public_path('storage/' . $event->gambar)))
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_event }}" class="event-thumb">
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="nama_event" class="form-label">Nama Event</label>
                    <input type="text" name="nama_event" id="nama_event" value="{{ old('nama_event', $event->nama_event) }}"
                           class="form-control @error('nama_event') is-invalid @enderror">
                    @error('nama_event')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal"
                           value="{{ old('tanggal', \Carbon\Carbon::parse($event->tanggal)->format('Y-m-d')) }}"
                           class="form-control @error('tanggal') is-invalid @enderror">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tempat" class="form-label">Tempat</label>
                    <input type="text" name="tempat" id="tempat" value="{{ old('tempat', $event->tempat) }}"
                           class="form-control @error('tempat') is-invalid @enderror">
                    @error('tempat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="penanggung_jawab" class="form-label">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" id="penanggung_jawab"
                           value="{{ old('penanggung_jawab', $event->penanggung_jawab) }}"
                           class="form-control @error('penanggung_jawab') is-invalid @enderror">
                    @error('penanggung_jawab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('events.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection