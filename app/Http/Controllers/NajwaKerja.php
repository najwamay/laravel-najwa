<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;

class NajwaKerja extends Controller
{
    public function index()
    {
        return view('pekerjaan.index', [
            'pekerjaan' => Pekerjaan::with('perusahaan')->latest()->Paginate(2)
        ]);
    }
    public function create(Pekerjaan $kerja)
    {
        return view('pekerjaan.create', ['kerja' => $kerja]);
    }
    public function detail(Pekerjaan $kerja)
    {
        return view('pekerjaan.show', ['kerja' => $kerja]);
    }
    public function save()
    {
        request()->validate([
            'posisi' => ['required', 'min:4'],
            'salary' => ['required']
        ]);
        Pekerjaan::create([
            'title' => request('posisi'),
            'salary' => request('salary'),
            'perusahaan_id' => 1
        ]);
        return redirect('/listkerja');
    }
    public function edit(Pekerjaan $kerja)
    {
        return view('pekerjaan.edit', ['kerja' => $kerja]);
    }
    public function update(Pekerjaan $kerja)
    {
        request()->validate([
            'posisi' => ['required', 'min:4'],
            'salary' => ['required']
        ]);
        $kerja->update([
            'title' => request('posisi'),
            'salary' => request('salary'),
        ]);
        return redirect('/listkerja/' . $kerja->id);
    }
    public function delete(Pekerjaan $kerja)
    {
        $kerja->delete();
        return redirect('/listkerja');
    }
}
