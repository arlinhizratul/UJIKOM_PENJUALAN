<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = ['pelayan_id', 'tanggal', 'total_harga'];

    public function pelayan()
    {
        return $this->belongsTo(Pelayan::class, 'pelayan_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }
}
