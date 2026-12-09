<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instruktur extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_instruktur',
        'nama',
        'jenis_kelamin',
        'no_telepon',
        'email',
        'spesialisasi',
        'alamat',
        'status',
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
