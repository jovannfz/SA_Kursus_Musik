<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sertifikat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_sertifikat',
        'siswa_id',
        'kelas_id',
        'alat_musik_id',
        'judul_sertifikat',
        'tingkat',
        'predikat',
        'tanggal_terbit',
        'penandatangan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function alatMusik(): BelongsTo
    {
        return $this->belongsTo(AlatMusik::class);
    }
}
