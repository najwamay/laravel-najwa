<?php

use App\Http\Controllers\NajwaKerja;
use App\Models\najwa_k3522054;
use Illuminate\Support\Facades\Route;
use App\Models\Pekerjaan;

Route::view('/', 'home');

Route::controller(NajwaKerja::class)->group(function () {
    // index pekerjaan
    Route::get('/listkerja', 'index');

    // input pekerjaan
    Route::get('/listkerja/create', 'create');

    // menampilkan detail pekerjaan
    Route::get('/listkerja/{kerja}', 'detail');

    // menyimpan pekerjaan ke DB
    Route::post('/listkerja', 'save');

    // edit pekerjaan
    Route::get('/listkerja/{kerja}/edit', 'edit');

    // update pekerjaan
    Route::patch('/listkerja/{kerja}', 'update');

    // delete pekerjaan
    Route::delete('/listkerja/{kerja}', 'delete');
});

Route::view('/contact', 'contact');

Route::get('/mahasiswa', function () {
    // Mengambil identitas unik dari model Identitas
    $identitasUnik = najwa_k3522054::getIdentitasNajwa();

    // Mengirim data ke view
    return view('mahasiswa.show', compact('identitasUnik'));
});
