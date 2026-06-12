@extends('layout.app')
@section('content')
<!-- Statistik Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3" >
        <div class="card-custom" style="background: linear-gradient(135deg, #2C5EAD, #C4E2F5) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75" style="color: #ffff !important;">Total Guru</h6>
                    <h2 class="mb-0" style="color: #ffff !important;">{{ $totalGuru }}</h2>
                </div>
                <i class="bi bi-person-badge fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card-custom" style="background: linear-gradient(135deg, #2C5EAD, #C4E2F5) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75" style="color: #ffff !important;">Mata Pelajaran</h6>
                    <h2 class="mb-0" style="color: #ffff !important;">{{ $totalMapel }}</h2>
                </div>
                <i class="bi bi-book fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card-custom" style="background: linear-gradient(135deg, #2C5EAD, #C4E2F5) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75" style="color: #ffff !important;">Kelas</h6>
                    <h2 class="mb-0" style="color: #ffff !important;">{{ $totalKelas }}</h2>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card-custom"  style="background: linear-gradient(135deg,  #2C5EAD, #C4E2F5) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75" style="color: #ffff !important;">Ruangan</h6>
                    <h2 class="mb-0" style="color: #ffff !important;">{{ $totalRuangan }}</h2>
                </div>
                <i class="bi bi-door-closed fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Terbaru -->
<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="bi bi-table"></i> Jadwal Pelajaran Terbaru</h5>
        <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-link" style="color: #2C5EAD;">Lihat semua →</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Guru</th>
                    <th>Mapel</th>
                    <th>Kelas</th>
                    <th>Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalTerbaru as $jadwal)
                <tr>
                    <td>{{ $jadwal->hari ?? '-' }}</td>
                    <td>{{ $jadwal->jam_mulai ?? '' }} - {{ $jadwal->jam_selesai ?? '' }}</td>
                    <td>{{ $jadwal->guru->nama_guru ?? $jadwal->guru->nama ?? '-' }}</td>
                    <td>{{ $jadwal->mapel->nama_mapel ?? $jadwal->mapel->nama ?? '-' }}</td>
                    <td>{{ $jadwal->kelas->nama_kelas ?? $jadwal->kelas->nama ?? '-' }}</td>
                    <td>{{ $jadwal->ruangan->nama_ruangan ?? $jadwal->ruangan->nama ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data jadwal</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .card-custom {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: none;
        padding: 20px;
        transition: transform 0.2s;
    }
    .card-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .bg-primary.card-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-success.card-custom { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .bg-warning.card-custom { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .bg-info.card-custom { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
</style>
@endsection