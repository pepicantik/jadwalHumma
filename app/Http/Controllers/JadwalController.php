<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Mapel;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwal = Jadwal::all();
        $guru = Guru::all();
        $mapel = Mapel::all();
        $kelas = Kelas::all();
        $ruangan = Ruangan::all();
        return view('admin.jadwal.index', compact('jadwal', 'guru', 'mapel', 'kelas', 'ruangan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guru = Guru::all();
        $mapel = Mapel::all();
        $kelas = Kelas::all();
        $ruangan = Ruangan::all();
        return view('admin.jadwal.create', compact('guru', 'mapel', 'kelas', 'ruangan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required',
            'mapel_id' => 'required',
            'kelas_id' => 'required',
            'ruangan_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
        
        Jadwal::create([
            'guru_id'=> $request->guru_id,       
            'mapel_id'=> $request->mapel_id,       
            'kelas_id'=> $request->kelas_id,       
            'ruangan_id'=> $request->ruangan_id,     
            'hari'=> $request->hari,     
            'jam_mulai'=> $request->jam_mulai,     
            'jam_selesai'=> $request->jam_selesai     
        ]);

        return redirect()->route('jadwal.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(jadwal $jadwal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $jadwal = Jadwal::find($id);
        $guru = Guru::all();
        $mapel = Mapel::all();
        $kelas = Kelas::all();
        $ruangan = Ruangan::all();
        return view('admin.jadwal.edit', compact('jadwal', 'guru', 'mapel', 'kelas', 'ruangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $jadwal = Jadwal::find($id);

        $jadwal->update([
            'guru_id'=> $request->guru_id,
            'mapel_id'=> $request->mapel_id,
            'kelas_id'=> $request->kelas_id,
            'ruangan_id'=> $request->ruangan_id,
            'hari'=> $request->hari,
            'jam_mulai'=> $request->jam_mulai,
            'jam_selesai'=> $request->jam_selesai
        ]);
        
        return redirect()->route('jadwal.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $jadwal = Jadwal::find($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index');
    }
}
