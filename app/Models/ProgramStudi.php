<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStudi extends Model
{
    protected $fillable = [
        'kode', 'nama', 'jenjang', 'akreditasi', 'deskripsi',
    ];

    public function dosens(): HasMany
    {
        return $this->hasMany(Dosen::class);
    }

    public function jadwalSeminars(): HasMany
    {
        return $this->hasMany(JadwalSeminar::class);
    }
}
