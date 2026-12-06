<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuPerpus extends Model
{
    protected $fillable = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
}