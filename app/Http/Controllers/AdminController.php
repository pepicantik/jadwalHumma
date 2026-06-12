<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Jadwal;

class AdminController extends Controller
{
    public function index()
    {
        $totalGuru = Guru::count();
        $totalMapel = Mapel::count();
        $totalKelas = Kelas::count();
        $totalRuangan = Ruangan::count();
        $totalJadwal = Jadwal::count(); 
        
        $jadwalTerbaru = Jadwal::with(['guru', 'mapel', 'kelas', 'ruangan'])
                            ->latest()
                            ->take(5)
                            ->get();
        
        return view('admin.dashboard', compact(
            'totalGuru', 'totalMapel', 'totalKelas', 
            'totalRuangan', 'totalJadwal', 'jadwalTerbaru'
        ));
    }
}
