<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MesinCuci extends Model
{
    protected $table = 'mesincuci';

    protected $fillable = [
        'nama_mc001',
        'jenis',
        'merek',
        'kapasitas_kg',
        'status_operasional',
    ];

    public $timestamps = false;
}