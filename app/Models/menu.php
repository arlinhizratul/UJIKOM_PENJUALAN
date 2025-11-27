<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus'; // tabel yang dipakai

    protected $fillable = [
        'nama_menu',
        'harga',
        'kategori',
        'stok',
        'deskripsi',
        'foto'
    ];
}
