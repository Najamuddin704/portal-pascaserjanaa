<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalSeminar extends Model
{
    protected $fillable = [
        'judul',
        'jenis',
        'mahasiswa_nama',
        'nim',
        'tanggal',
        'jam_mulai',
        'ruangan',
        'dosen_id',
        'program_studi_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }
}
