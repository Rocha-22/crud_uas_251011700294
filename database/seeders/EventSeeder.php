<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'id_event' => 'EVT-001',
                'gambar' => 'sample-futsal.jpg',
                'nama_event' => 'Turnamen Futsal Antar Mahasiswa UNPAM',
                'tanggal' => '2026-12-20',
                'tempat' => 'GOR Serpong Tangerang Selatan',
                'penanggung_jawab' => 'Rizky Rocha',
            ],
            [
                'id_event' => 'EVT-002',
                'gambar' => 'sample-badminton.jpg',
                'nama_event' => 'Kejuaraan Bulu Tangkis Piala Dekan',
                'tanggal' => '2026-12-27',
                'tempat' => 'Hall Olahraga Pamulang',
                'penanggung_jawab' => 'Jelsi lubis',
            ],
        ];

        foreach ($samples as $item) {
            Event::updateOrCreate(
                ['id_event' => $item['id_event']],
                $item
            );
        }
    }
}