<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Event Olahraga</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 24px;
        }
        .kop-surat {
            border-bottom: 3px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop-surat .instansi {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #475569;
            margin-bottom: 4px;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 16px;
            color: #0f172a;
        }
        .meta {
            margin-top: 6px;
            font-size: 10px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        img.thumb {
            width: 64px;
            height: 44px;
            object-fit: cover;
            border-radius: 4px;
        }
        .footer-pdf {
            margin-top: 24px;
            width: 100%;
            font-size: 10px;
            color: #475569;
        }
        .ttd-box {
            width: 240px;
            margin-left: auto;
            text-align: center;
            margin-top: 16px;
        }
        .ttd-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <div class="instansi">Program Studi Sistem Informasi S1 — Universitas Pamulang</div>
        <h2>LAPORAN DATA EVENT OLAHRAGA</h2>
        <div class="meta">
            Mata Kuliah: Rekayasa Web | Penyusun: Rizky Rocha (NIM: 251011700294) | Dicetak: {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 36px;">No</th>
                <th style="width: 85px;">ID Event</th>
                <th style="width: 78px;">Gambar</th>
                <th>Nama Event</th>
                <th style="width: 85px;">Tanggal</th>
                <th>Tempat</th>
                <th>Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $index => $event)
                @php
                    $gambarNama = $event->gambar ? basename($event->gambar) : null;
                    $storagePath = $event->gambar ? public_path('storage/' . $event->gambar) : null;
                    $imagesPath = $gambarNama ? public_path('images/' . $gambarNama) : null;
                    $defaultPath = public_path('images/default-event.jpg');

                    if ($storagePath && file_exists($storagePath)) {
                        $pdfGambar = $storagePath;
                    } elseif ($imagesPath && file_exists($imagesPath)) {
                        $pdfGambar = $imagesPath;
                    } elseif (file_exists($defaultPath)) {
                        $pdfGambar = $defaultPath;
                    } else {
                        $pdfGambar = null;
                    }
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $event->id_event }}</strong></td>
                    <td>
                        @if($pdfGambar)
                            <img src="{{ str_replace('\\', '/', $pdfGambar) }}" class="thumb" alt="gambar">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $event->nama_event }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $event->tempat }}</td>
                    <td>{{ $event->penanggung_jawab }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 14px;">Tidak ada data event olahraga</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-pdf">
        <div class="ttd-box">
            <div>Tangerang Selatan, {{ now()->translatedFormat('d F Y') }}</div>
            <div>Penanggung Jawab Data,</div>
            <div class="ttd-space"></div>
            <div><strong><u>Rizky Rocha</u></strong></div>
            <div>NIM. 251011700294</div>
        </div>
    </div>
</body>
</html>