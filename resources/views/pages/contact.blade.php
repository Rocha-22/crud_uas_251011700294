@extends('layouts.app')

@section('title', 'Kontak & Koordinasi - RochaSportEvent')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold mb-1">Koordinasi & Layanan Event</h1>
    <p class="text-muted mb-0">Jalur informasi jadwal pertandingan, lokasi venue, dan konfirmasi kegiatan olahraga.</p>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Pusat Informasi Jadwal & Venue</h5>
                <p class="text-muted small mb-3">
                    Layanan informasi terkait jadwal tanding, perubahan lokasi venue, serta data penanggung jawab kegiatan olahraga.
                </p>
                <p class="mb-2"><strong>Jam Layanan Informasi:</strong> Senin – Sabtu, 08.00 – 17.00 WIB</p>
                <p class="mb-2"><strong>Cakupan Wilayah:</strong> Seluruh Indonesia</p>
                <p class="mb-0"><strong>Status Pembaruan:</strong> Mengikuti jadwal event resmi terdaftar</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Akses Cepat Agenda Olahraga</h5>
                <p class="text-muted small mb-3">
                    Cari event berdasarkan nama kegiatan, lokasi venue, atau penanggung jawab langsung melalui daftar event publik.
                </p>
                <a href="{{ route('public.events') }}" class="btn btn-primary fw-semibold">Cari Data Event</a>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary ms-1">Beranda Publik</a>
            </div>
        </div>
    </div>
</div>
@endsection