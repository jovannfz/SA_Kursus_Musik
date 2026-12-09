<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'kode_kelas',
        'nama_kelas',
        'instruktur_id',
        'alat_musik_id',
        'hari_id',
        'jam_id',
        'ruangan_id',
        'biaya_id',
        'tanggal_mulai',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(Instruktur::class);
    }

    public function alatMusik(): BelongsTo
    {
        return $this->belongsTo(AlatMusik::class);
    }

    public function hari(): BelongsTo
    {
        return $this->belongsTo(Hari::class);
    }

    public function jam(): BelongsTo
    {
        return $this->belongsTo(Jam::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function biaya(): BelongsTo
    {
        return $this->belongsTo(Biaya::class);
    }

    public function siswas(): BelongsToMany
    {
        return $this->belongsToMany(Siswa::class, 'kelas_siswa')->withTimestamps();
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }
}
