<?php

namespace App\Http\Controllers;

use App\Models\RiwayatAktivitas;

class RiwayatAktivitasController extends Controller
{
    public function index()
    {
        $aktivitas = RiwayatAktivitas::with('user')
            ->latest('tanggal_aktivitas')
            ->paginate(15);

        return view('riwayat.index', compact('aktivitas'));
    }
}
