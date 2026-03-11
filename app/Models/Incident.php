<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ← wajib ada
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
        use HasFactory; // ← wajib ada
    protected $fillable = [
        'jenis_bencana',
        'waktu_kejadian',
        'desa',
        'kecamatan',
        'jumlah_korban',
        'status',
        'deskripsi',
        'latitude',
        'longitude',
    ];

    public function victims()
    {
        return $this->hasMany(Victim::class);
    }
}
