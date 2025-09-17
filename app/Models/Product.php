<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_barang',
        'status_barang',
        'jumlah_barang',
        'gambar',
    ];

        public function pinjams()
    {
        return $this->hasMany(\App\Models\Pinjem::class, 'product_id');
    }
}
