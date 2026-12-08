<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'nama',
        'whatsapp',
        'layanan',
        'berat',
    ];

    public $timestamps = false;
}
