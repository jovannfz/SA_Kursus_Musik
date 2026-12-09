<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'siswa_id',
        'instruktur_id',
        'tanggal_penilaian',
        'nilai_teknik',
        'nilai_teori',
        'nilai_akhir',
        'predikat',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_penilaian' => 'date',
        'nilai_akhir' => 'decimal:2',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(Instruktur::class);
    }
}
