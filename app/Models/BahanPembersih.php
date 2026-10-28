<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanPembersih extends Model
{
    protected $table = 'bahan_pembersih';

    protected $fillable = [
        'nama_bahan',
        'jenis_bahan',
        'stok',
        'satuan_stok'
    ];

    public $timestamps = false;
}