<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'id_event',
        'gambar',
        'nama_event',
        'tanggal',
        'tempat',
        'penanggung_jawab',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}