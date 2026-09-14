<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama' => 'Marcella Audiya Putri',
            'nim' => '251011701043',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'marcellaaudiya28@gmail.com',
            'status' => 'Aktif',
            'foto' => 'images/cella.png'
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}

