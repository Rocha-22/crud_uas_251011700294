@extends('layouts.app')

@section('title', 'Daftar Data Event - RochaSportEvent')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold mb-1">Data Event Olahraga</h1>
    <p class="text-muted mb-0">Daftar lengkap jadwal, lokasi venue, dan penanggung jawab event olahraga.</p>
</div>

<form action="{{ route('public.events') }}" method="GET" class="row g-2 mb-4">
    <div class="col-md-9 col-lg-10">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="Cari ID event, nama event, tempat venue, atau penanggung jawab..."
        >
    </div>
    <div class="col-md-3 col-lg-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100 fw-semibold">Cari</button>
        @if(request('search'))
            <a href="{{ route('public.events') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

@if($events->isEmpty())
    <div class="alert alert-info rounded-3 shadow-sm">
        {{ request('search') ? 'Data event tidak ditemukan untuk kata kunci "' . request('search') . '".' : 'Belum ada data event olahraga yang tersedia.' }}
    </div>
@else
    <div class="row g-4">
        @foreach($events as $event)
            @php
                $gambarNama = $event->gambar
                    ? basename($event->gambar)
                    : null;

                $storageGambar = $event->gambar
                    && file_exists(public_path('storage/' . $event->gambar));

                $publicGambar = $gambarNama
                    && file_exists(public_path('images/' . $gambarNama));
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="card event-card h-100">
                    <div class="event-image-wrapper">
                        @if($storageGambar)
                            <img
                                src="{{ asset('storage/' . $event->gambar) }}"
                                class="card-img-top card-img-event"
                                alt="{{ $event->nama_event }}"
                                style="width:100%; height:225px; object-fit:cover;"
                            >
                        @elseif($publicGambar)
                            <img
                                src="{{ asset('images/' . $gambarNama) }}"
                                class="card-img-top card-img-event"
                                alt="{{ $event->nama_event }}"
                                style="width:100%; height:225px; object-fit:cover;"
                            >
                        @else
                            <img
                                src="{{ asset('images/default-event.jpg') }}"
                                class="card-img-top card-img-event"
                                alt="Gambar default event"
                                style="width:100%; height:225px; object-fit:cover;"
                            >
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="event-id">
                                {{ $event->id_event }}
                            </span>

                            <span class="event-date">
                                {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <h5 class="event-title mb-3">
                            {{ $event->nama_event }}
                        </h5>

                        <div class="event-info mb-2">
                            <strong>Lokasi:</strong>
                            {{ $event->tempat }}
                        </div>

                        <div class="event-info mb-3">
                            <strong>Penanggung Jawab:</strong>
                            {{ $event->penanggung_jawab }}
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <a href="{{ route('events.show', $event) }}"
                               class="btn event-detail-btn w-100">
                                Lihat Detail Event
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
        <div class="small text-muted">
            Menampilkan {{ $events->firstItem() }} sampai {{ $events->lastItem() }} dari {{ $events->total() }} data
        </div>
        <div>
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
@endsection