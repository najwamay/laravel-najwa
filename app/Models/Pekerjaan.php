<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Pekerjaan extends Model
{
  use HasFactory;
  protected $table = 'pekerjaan';
  protected $fillable = ['title', 'salary', 'perusahaan_id'];

  protected $guarded = [];

  public function perusahaan() {
    return $this->belongsTo(Perusahaan::class);
  }
  public function daftar_kategori() {
    return $this->belongsToMany(kategori::class, 'pekerjaan_kategori');
  }
}

?>