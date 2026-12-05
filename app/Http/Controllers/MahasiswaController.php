<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa', [
            'daftar_mhs' => Mahasiswa::ambilSemua()
        ]);
    }

    public function detail($nim)
    {
        $mhs = Mahasiswa::cariBerdasarkanNim($nim);

        if (!$mhs) {
            abort(404);
        }

        return "NIM: <b>" . $mhs['nim'] . "</b><br>Nama: <b>" . $mhs['nama'] . "</b><br>IPK: <b>" . $mhs['ipk'] . "</b>";
    }
}