<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logistic extends Model
{
    protected $fillable = [
        'nama_item',
        'jenis_item',
        'stok',
        'satuan',
        'kondisi',
    ];
}
