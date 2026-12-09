<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LombaMusik extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lomba',
        'tanggal_lomba',
        'lokasi',
        'kategori',
        'siswa_id',
        'alat_musik_id',
        'prestasi',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_lomba' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function alatMusik(): BelongsTo
    {
        return $this->belongsTo(AlatMusik::class);
    }
}
