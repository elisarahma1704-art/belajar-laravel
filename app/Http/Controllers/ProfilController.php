<?php

namespace App\Http\Controllers;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = [
            'nama' => 'Mahasiswa Laravel',
            'prodi' => 'Teknik Informatika',
            'status' => 'Aktif Kuliah'
        ];

        return view('profil', compact('profil'));
    }
}