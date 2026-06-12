@extends('layout.app')
@section('content')

<style>
    .card-body{
        padding: 40px;
    }
    .custom-card{
        border: 0;
        background-color: #ffff;
        border-radius: 15px;
        box-shadow: 0 10px 20px 10px rgb(0, 0, 0, 0.05);
        overflow: hidden;
        margin-top: 30px;        
    }
    .custom-card-header{
        padding: 25px 20px;
        border-bottom: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .custom-label{
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 8px;
        text-align: left;
        display: block;
    }
    .custom-input{
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 15px;
    }
    .custom-select{
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 15px;
    }
    .custom-container{
        width: 100%;
        min-height: 100vh;
    }
    .form-control:focus {
    border-color: #2F578A !important;
    box-shadow: 0 0 0 0.25rem rgba(47, 87, 138, 0.25);
    }
</style>
<body>
    <div class="container">
        <div class="row justify-content-center">
        <div class="col-md-8">

        <div class="card custom-card ">
        <div class="card-body">
        <h1 class="mt-4 custom-card-header">Tambah Data Jadwal</h1>

        <form action="{{ route('jadwal.store')}}" method="post">
            @csrf
            
            <label class="mt-4 custom-label">Nama Guru</label>
            <select name="guru_id" class="form-control mt-2 custom-select">
                <option value="">Pilih Nama Guru</option>
                @foreach($guru as $g)
                    <option value="{{$g ->id}}">{{ $g->nama_guru}}</option>
                @endforeach
            </select>

            <label class="mt-2 custom-label">Mata Pelajaran</label>
            <select name="mapel_id" class="form-control mt-2 custom-select">
                <option value="">Pilih Mapel</option>
                @foreach($mapel as $m)
                    <option value="{{$m ->id}}">{{ $m->nama_mapel}}</option>
                @endforeach
            </select>

            <label class="mt-2 custom-label">Kelas</label>
            <select name="kelas_id" class="form-control mt-2 custom-select">
                <option value="">Kelas - Jurusan</option>
                @foreach($kelas as $k)
                    <option value="{{$k ->id}}">{{ $k->nama_kelas}} - {{ $k->jurusan }}</option>
                @endforeach
            </select>

            <label class="mt-2 custom-label">Ruangan</label>
            <select name="ruangan_id" class="form-control mt-2 custom-select">
                <option value="">Ruangan Kelas</option>
                @foreach($ruangan as $r)
                    <option value="{{$r ->id}}">{{ $r->nama_ruangan}}</option>
                @endforeach
            </select>

            <label class="mt-2 custom-label">Hari</label>
            <select name="hari" class="form-control custom-select">
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
            </select>

            <label class="mt-2 custom-label">Jam Mulai</label>
            <input class="form-control mt-2 custom-input" type="time" name="jam_mulai" id="" placeholder="Jam Mulai" required>

            <label class="mt-2 custom-label">Jam Mulai</label>
            <input class="form-control mt-2 custom-input" type="time" name="jam_selesai" id="" placeholder="Jam Selesai" required>

            <input type="submit" value="Tambahkan" class="form-control mt-2 btn btn-primary mt-3" style="background-color: #2F578A; color:#ffff;">
            <a href="{{ route('jadwal.index') }}" class="btn form-control mt-3 btn-back"
            style="background:transparent; color:#2F578A; border:1.5px solid #FAB95B; color:#FF8C00; border-radius:6px; padding:5px 12px;"
            onmouseover="this.style.background='#FAB95B'; this.style.color='#fff';"
            onmouseout="this.style.background='transparent'; this.style.color='#FAB95B';">Kembali</a>
        </form>
    </div>
@endsection