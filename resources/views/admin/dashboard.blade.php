
@extends('layouts.app')

@section('title', 'Dashboard Admin - RochaSportEvent')

@section('content')

<style>
    .dashboard-header {
        background: linear-gradient(115deg, #14243c, #2459b5);
        color: white;
        border-radius: 18px;
        padding: 27px 30px;
        margin-bottom: 27px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        right: -60px;
        top: -110px;
        box-shadow: 0 0 0 30px rgba(255,255,255,.04);
    }

    .dashboard-header-content {
        position: relative;
        z-index: 1;
    }

    .dashboard-subtitle {
        color: #d0def1;
        font-size: .88rem;
    }

    .dashboard-date {
        display: inline-block;
        padding: 8px 13px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 9px;
        font-size: .8rem;
        color: white;
    }

    .dashboard-stat {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(16,29,53,.035);
        transition: .3s ease;
    }

    .dashboard-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(16,29,53,.09);
    }

    .dashboard-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .dashboard-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .icon-blue {
        background: #eaf2ff;
        color: #2459b5;
    }

    .icon-green {
        background: #e5f7ee;
        color: #19965a;
    }

    .icon-orange {
        background: #fff3df;
        color: #d99018;
    }

    .stat-caption {
        color: #718096;
        font-size: .82rem;
        font-weight: 600;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #14243c;
        margin-top: 4px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(16,29,53,.035);
        height: 100%;
    }

    .panel-heading {
        color: #17243a;
        font-size: 1.02rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .panel-description {
        color: #8491a5;
        font-size: .82rem;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        color: #263750;
        margin-bottom: 12px;
        transition: .25s ease;
    }

    .quick-action:hover {
        border-color: #9abce9;
        background: #f6f9ff;
        color: #2459b5;
        transform: translateX(4px);
    }

    .quick-action-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2ff;
        color: #2459b5;
        border-radius: 11px;
        font-weight: 800;
    }

    .quick-action-title {
        font-weight: 700;
        font-size: .88rem;
        margin-bottom: 3px;
    }

    .quick-action-description {
        color: #8491a5;
        font-size: .75rem;
    }

    .dashboard-info {
        background: #f5f8fd;
        border: 1px solid #e5edf7;
        border-radius: 12px;
        padding: 17px;
        margin-top: 20px;
    }

    @media(max-width: 767px) {
        .dashboard-header {
            padding: 23px 20px;
        }

        .dashboard-panel {
            padding: 19px;
        }
    }
</style>

{{-- HEADER --}}
<div class="dashboard-header">
    <div class="dashboard-header-content">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <div class="small text-white-50 fw-semibold mb-2">
                    ADMINISTRATOR PANEL
                </div>

                <h3 class="fw-bold mb-2">
                    Selamat Datang, {{ auth()->user()->name ?? auth()->user()->username }}!
                </h3>

                <p class="dashboard-subtitle mb-0">
                    Kelola informasi dan agenda kegiatan olahraga
                    melalui dashboard RochaSportEvent.
                </p>
            </div>

            <div class="dashboard-date">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </div>

    </div>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="dashboard-stat">

            <div class="dashboard-stat-top">
                <div class="dashboard-icon icon-blue">01</div>
                <span class="badge bg-light text-primary">EVENT</span>
            </div>

            <div class="stat-caption">Total Event Terdaftar</div>

            <div class="stat-value">
                {{ $totalEvents ?? 0 }}
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-stat">

            <div class="dashboard-stat-top">
                <div class="dashboard-icon icon-green">02</div>
                <span class="badge bg-light text-success">VENUE</span>
            </div>

            <div class="stat-caption">Lokasi Venue</div>

            <div class="stat-value">
                {{ $totalVenues ?? 0 }}
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-stat">

            <div class="dashboard-stat-top">
                <div class="dashboard-icon icon-orange">03</div>
                <span class="badge bg-light text-warning">AGENDA</span>
            </div>

            <div class="stat-caption">Event Mendatang</div>

            <div class="stat-value">
                {{ $upcomingEvents ?? 0 }}
            </div>

        </div>
    </div>

</div>

{{-- PANEL PENGELOLAAN --}}
<div class="row g-4">

    <div class="col-lg-7">

        <div class="dashboard-panel">

            <div class="mb-4">
                <h5 class="panel-heading">Pengelolaan Event</h5>
                <p class="panel-description mb-0">
                    Pilih menu untuk mengelola data kegiatan olahraga.
                </p>
            </div>

            <a href="{{ route('events.create') }}" class="quick-action">

                <div class="quick-action-icon">+</div>

                <div>
                    <div class="quick-action-title">
                        Tambah Event Baru
                    </div>

                    <div class="quick-action-description">
                        Masukkan informasi kegiatan olahraga terbaru.
                    </div>
                </div>

            </a>

            <a href="{{ route('events.index') }}" class="quick-action">

                <div class="quick-action-icon">02</div>

                <div>
                    <div class="quick-action-title">
                        Kelola Data Event
                    </div>

                    <div class="quick-action-description">
                        Lihat, edit, dan hapus data event.
                    </div>
                </div>

            </a>

            <a href="{{ route('events.exportPdf') }}"
               target="_blank"
               class="quick-action mb-0">

                <div class="quick-action-icon">PDF</div>

                <div>
                    <div class="quick-action-title">
                        Export Laporan PDF
                    </div>

                    <div class="quick-action-description">
                        Cetak laporan data event dalam format PDF.
                    </div>
                </div>

            </a>

        </div>

    </div>

    <div class="col-lg-5">

        <div class="dashboard-panel">

            <h5 class="panel-heading">Informasi Sistem</h5>

            <p class="panel-description">
                Informasi aplikasi dan identitas pengembang.
            </p>

            <div class="dashboard-info">

                <div class="small text-muted mb-1">
                    Nama Aplikasi
                </div>

                <div class="fw-bold mb-3">
                    RochaSportEvent
                </div>

                <div class="small text-muted mb-1">
                    Pengembang
                </div>

                <div class="fw-bold mb-3">
                    Rizky Rocha
                </div>

                <div class="small text-muted mb-1">
                    NIM
                </div>

                <div class="fw-bold mb-3">
                    251011700294
                </div>

                <div class="small text-muted mb-1">
                    Program Studi
                </div>

                <div class="fw-bold">
                    Sistem Informasi S1
                </div>

            </div>

            <a href="{{ route('home') }}"
               class="btn btn-outline-primary w-100 mt-3">
                Lihat Website Publik
            </a>

        </div>

    </div>

</div>

@endsection
