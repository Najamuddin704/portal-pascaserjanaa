<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    protected $fillable = [
        'nidn', 'nama', 'gelar', 'jabatan_fungsional',
        'bidang_keahlian', 'foto', 'program_studi_id',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function jadwalSeminars(): HasMany
    {
        return $this->hasMany(JadwalSeminar::class);
    }
}
