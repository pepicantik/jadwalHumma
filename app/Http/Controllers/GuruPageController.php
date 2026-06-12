<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use Illuminate\Http\Request;
class GuruPageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function dashboard()
    {
        return view('guru.dashboard');   
    }

    public function guruPage() 
    {
        $guru = Guru::all();
        return view('guru.index', compact('guru'));
    }

    public function jadwalGuru(String $id)
    {
        $jadwal = Jadwal::with(['guru', 'mapel', 'kelas', 'ruangan'])->where('guru_id', $id)->get();
        return view('guru.jadwal', compact('jadwal'));
    }
}
