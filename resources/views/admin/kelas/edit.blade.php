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
        <h1 class="mt-4 custom-card-header">Edit Data Kelas</h1>

        <form action="{{ route('kelas.update', $kelas->id)}}" method="post">
            @csrf
            @method('PUT')

            <label class="mt-2 custom-label">Nama Kelas</label>
            <input class="form-control mt-2 custom-input" type="text" name="nama_kelas" id="" required value="{{$kelas->nama_kelas}}">

            <label class="mt-2 custom-label">Jurusan </label>
            <select name="jurusan" class="form-control custom-select">
                <option value="TSM" {{ old('jurusan', $kelas->jurusan) == 'TSM' ? 'selected' : '' }}>TSM</option>
                <option value="TKR" {{ old('jurusan', $kelas->jurusan) == 'TKR' ? 'selected' : '' }}>TKR</option>
                <option value="DPB" {{ old('jurusan', $kelas->jurusan) == 'DPB' ? 'selected' : '' }}>DPB</option>
                <option value="TEI" {{ old('jurusan', $kelas->jurusan) == 'TEI' ? 'selected' : '' }}>TEI</option>
                <option value="RPL" {{ old('jurusan', $kelas->jurusan) == 'RPL' ? 'selected' : '' }}>RPL</option>
                <option value="DPIB" {{ old('jurusan', $kelas->jurusan) == 'DPIB' ? 'selected' : '' }}>DPIB</option>
                <option value="TPTL" {{ old('jurusan', $kelas->jurusan) == 'TPTL' ? 'selected' : '' }}>TPTL</option>
                <option value="KULINER" {{ old('jurusan', $kelas->jurusan) == 'KULINER' ? 'selected' : '' }}>KULINER</option>
            </select>

            <input type="submit" value="Tambahkan" class="form-control mt-2 btn btn-primary mt-3" style="background-color: #2F578A; color:#ffff;">
            <a href="{{ route('kelas.index', ['id_kelas' => $kelas->id]) }}" class="btn form-control mt-3 btn-back"
            style="background:transparent; color:#2F578A; border:1.5px solid #FAB95B; color:#FF8C00; border-radius:6px; padding:5px 12px;"
            onmouseover="this.style.background='#FAB95B'; this.style.color='#fff';"
            onmouseout="this.style.background='transparent'; this.style.color='#FAB95B';">Kembali</a>
        </form>
    </div>
@endsection