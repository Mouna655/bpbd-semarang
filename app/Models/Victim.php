<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Victim extends Model
{
    protected $fillable = [
        'incident_id',
        'nama',
        'umur',
        'jenis_kelamin',
        'status_korban',
        'kejadian',
        'alamat',
        'keterangan',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}
