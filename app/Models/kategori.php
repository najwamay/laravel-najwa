<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    use HasFactory;

    public function daftar_pekerjaan() {
        return $this->belongsToMany(Pekerjaan::class, 'pekerjaan_kategori');
    }
}
