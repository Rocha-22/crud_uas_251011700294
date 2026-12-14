@extends('layouts.app')

@section('title', 'Beranda - RochaSportEvent')

@section('content')

<style>
    .home-hero {
        position: relative;
        overflow: hidden;
        min-height: 390px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(100deg, rgba(13,29,55,.97), rgba(25,75,145,.83)),
            url("{{ asset('images/bg-login.jpg') }}") center/cover no-repeat;
        border-radius: 24px;
        padding: 55px 45px;
        color: white;
        box-shadow: 0 20px 45px rgba(16,29,53,.16);
    }

    .home-hero::after {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        right: -120px;
        bottom: -230px;
        box-shadow: 0 0 0 40px rgba(255,255,255,.04),
                    0 0 0 80px rgba(255,255,255,.025);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(245,166,35,.16);
        border: 1px solid rgba(245,166,35,.45);
        color: #ffd27a;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: .78rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .hero-heading {
        font-size: clamp(2.1rem, 5vw, 3.5rem);
        line-height: 1.16;
        font-weight: 800;
        letter-spacing: -1.5px;
        margin-bottom: 18px;
    }

    .hero-description {
        color: #d5e2f5;
        font-size: 1rem;
        line-height: 1.8;
        max-width: 560px;
        margin-bottom: 28px;
    }

    .hero-primary-btn {
        background: #f5a623;
        color: #14243c;
        border: 0;
        padding: 13px 23px;
        font-weight: 700;
        border-radius: 10px;
    }

    .hero-primary-btn:hover {
        background: #ffc04d;
        color: #14243c;
    }

    .hero-secondary-btn {
        color: white;
        border: 1px solid rgba(255,255,255,.55);
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 600;
    }

    .hero-secondary-btn:hover {
        background: white;
        color: #14243c;
    }

    .section-eyebrow {
        color: #2863b8;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .section-heading {
        color: #14243c;
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -.6px;
        margin-bottom: 8px;
    }

    .section-description {
        color: #718096;
        font-size: .9rem;
        line-height: 1.7;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #e8edf5;
        box-shadow: 0 6px 20px rgba(16,29,53,.04);
        height: 100%;
        transition: .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(16,29,53,.09);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf2ff;
        color: #2459b5;
        font-size: 1.25rem;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .stat-number {
        font-size: 1.8rem;
        color: #14243c;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .stat-label {
        font-size: .83rem;
        color: #718096;
    }

    .event-section {
        margin-top: 55px;
    }

    .event-image-wrapper {
        position: relative;
        overflow: hidden;
        background: #e7edf6;
    }

    .event-image-wrapper .card-img-event {
        display: block;
    }

    .event-image-placeholder {
        height: 225px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8494ab;
        font-size: .9rem;
        background: #e8edf5;
    }

    .event-date {
        color: #718096;
        font-size: .78rem;
        font-weight: 600;
    }

    .event-id {
        background: #eaf2ff;
        color: #2459b5;
        font-weight: 800;
        border-radius: 7px;
        padding: 6px 9px;
        font-size: .72rem;
    }

    .event-title {
        color: #17243a;
        font-size: 1.04rem;
        font-weight: 800;
        line-height: 1.5;
    }

    .event-info {
        color: #718096;
        font-size: .82rem;
        line-height: 1.7;
    }

    .event-info strong {
        color: #34445e;
    }

    .event-detail-btn {
        border: 1px solid #2459b5;
        color: #2459b5;
        padding: 9px;
        font-size: .82rem;
        border-radius: 9px;
    }

    .event-detail-btn:hover {
        background: #2459b5;
        color: white;
    }

    .empty-event {
        padding: 50px 20px;
        background: white;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        text-align: center;
    }

    .home-bottom-banner {
        margin-top: 55px;
        background: linear-gradient(120deg, #14243c, #2459b5);
        color: white;
        border-radius: 18px;
        padding: 30px;
    }

    @media (max-width: 767px) {
        .home-hero {
            padding: 38px 24px;
            min-height: 360px;
        }

        .hero-heading {
            letter-spacing: -.8px;
        }

        .section-heading {
            font-size: 1.4rem;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="home-hero mb-4">
    <div class="hero-content animate-fade">

        <div class="hero-eyebrow">
            <span>●</span> PORTAL INFORMASI OLAHRAGA
        </div>

        <h1 class="hero-heading">
            Temukan Agenda<br>
            Event Olahraga Anda.
        </h1>

        <p class="hero-description">
            Dapatkan informasi jadwal pertandingan, lokasi venue,
            dan penanggung jawab kegiatan olahraga melalui
            RochaSportEvent.
        </p>

        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('public.events') }}"
               class="btn hero-primary-btn">
                Jelajahi Event
            </a>

            <a href="{{ route('about') }}"
               class="btn hero-secondary-btn">
                Tentang Kami
            </a>
        </div>

    </div>
</section>

{{-- STATISTIK --}}
<section class="mb-5">
    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">01</div>
                <div class="stat-number">{{ $events->count() }}</div>
                <div class="stat-label">Total Event Terdaftar</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">02</div>
                <div class="stat-number">
                    {{ $events->pluck('tempat')->filter()->unique()->count() }}
                </div>
                <div class="stat-label">Lokasi Venue</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">03</div>
                <div class="stat-number">{{ now()->year }}</div>
                <div class="stat-label">Periode Agenda</div>
            </div>
        </div>

    </div>
</section>

{{-- DAFTAR EVENT --}}
<section class="event-section">

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">

        <div>
            <div class="section-eyebrow">AGENDA TERBARU</div>
            <h2 class="section-heading">Event Olahraga</h2>
            <p class="section-description mb-0">
                Informasi kegiatan olahraga yang telah terdaftar.
            </p>
        </div>

        <a href="{{ route('public.events') }}"
           class="btn btn-outline-primary px-4">
            Lihat Semua Event
        </a>

    </div>

    @if($events->isEmpty())

        <div class="empty-event">
            <div class="stat-icon mx-auto">!</div>
            <h5 class="fw-bold">Belum Ada Event</h5>
            <p class="text-muted mb-0">
                Data event olahraga belum tersedia saat ini.
            </p>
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

                        {{-- GAMBAR EVENT --}}
                        <div class="event-image-wrapper">

                            @if($storageGambar)
                                <img
                                    src="{{ asset('storage/' . $event->gambar) }}"
                                    class="card-img-event"
                                    alt="{{ $event->nama_event }}"
                                    style="width:100%; height:225px; object-fit:cover;"
                                >
                            @elseif($publicGambar)
                                <img
                                    src="{{ asset('images/' . $gambarNama) }}"
                                    class="card-img-event"
                                    alt="{{ $event->nama_event }}"
                                    style="width:100%; height:225px; object-fit:cover;"
                                >
                            @else
                                <img
                                    src="{{ asset('images/default-event.jpg') }}"
                                    class="card-img-event"
                                    alt="Gambar event"
                                    style="width:100%; height:225px; object-fit:cover;"
                                >
                            @endif

                        </div>

                        {{-- INFORMASI EVENT --}}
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

    @endif

</section>

{{-- CTA --}}
<section class="home-bottom-banner">
    <div class="row align-items-center gy-3">

        <div class="col-lg-8">
            <h4 class="fw-bold mb-2">
                Ingin mengetahui informasi event lainnya?
            </h4>

            <p class="mb-0 text-white-50">
                Jelajahi daftar kegiatan olahraga melalui halaman
                data event RochaSportEvent.
            </p>
        </div>

        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('public.events') }}"
               class="btn btn-light fw-bold px-4 py-2">
                Lihat Agenda
            </a>
        </div>

    </div>
</section>

@endsection
