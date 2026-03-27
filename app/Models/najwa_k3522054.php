<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class najwa_k3522054 extends Model
{
    use HasFactory;

    public static function getIdentitasNajwa(){
        // Mengambil variabel dari file .env
        return env('IDENTITAS_MAHASISWA', 'default_identitas');
    }

}
