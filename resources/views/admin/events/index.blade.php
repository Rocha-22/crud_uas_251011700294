@extends('layouts.app')

@section('title', 'Data Event Olahraga')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Data Event Olahraga</h3>
        <small class="text-muted">NIM: 251011700294 | Kategori Data Entri (Akhiran 4)</small>
    </div>
    <div class="d-flex gap-2">
       <a href="{{ route('events.exportPdf') }}" class="btn btn-outline-danger btn-sm fw-semibold" target="_blank">Preview / Export PDF</a>
       <a href="{{ route('events.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('events.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-8 col-lg-9">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari ID event, nama event, tempat, atau penanggung jawab..."
        >
    </div>
    <div class="col-md-4 col-lg-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100 fw-semibold">Cari</button>
        @if(request('search'))
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>
        <div class="table-responsive">
            <table id="eventsTable" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Event</th>
                        <th>Gambar</th>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Tempat</th>
                        <th>Penanggung Jawab</th>
                        <th style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        @php
                            $gambarNama = $event->gambar
                                ? basename($event->gambar)
                                : null;

                            $storageGambar = $event->gambar
                                && file_exists(public_path('storage/' . $event->gambar));

                            $publicGambar = $gambarNama
                                && file_exists(public_path('images/' . $gambarNama));
                        @endphp
                      <tr>
                            <td>{{ $events->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $event->id_event }}</td>
                            <td>
                                @if($storageGambar)
                                    <img
                                        src="{{ asset('storage/' . $event->gambar) }}"
                                        alt="{{ $event->nama_event }}"
                                        class="event-thumb"
                                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;"
                                    >
                                @elseif($publicGambar)
                                    <img
                                        src="{{ asset('images/' . $gambarNama) }}"
                                        alt="{{ $event->nama_event }}"
                                        class="event-thumb"
                                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;"
                                    >
                                @else
                                    <img
                                        src="{{ asset('images/default-event.jpg') }}"
                                        alt="{{ $event->nama_event }}"
                                        class="event-thumb"
                                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;"
                                    >
                                @endif
                            </td>
                            <td>{{ $event->nama_event }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $event->tempat }}</td>
                            <td>{{ $event->penanggung_jawab }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->total() > 0)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <div class="small text-muted">
                    Menampilkan {{ $events->firstItem() }} sampai {{ $events->lastItem() }} dari {{ $events->total() }} data
                </div>
                <div>
                    {{ $events->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection