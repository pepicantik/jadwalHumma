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
        <h1 class="mt-4 custom-card-header">Tambah Data Kelas</h1>

        <form action="{{ route('kelas.store')}}" method="post">
            @csrf

            <label class="mt-2 custom-label">Nama Kelas</label>
            <input class="form-control mt-2 custom-input" type="text" name="nama_kelas" id="" placeholder="Nama Kelas" required>

            <label class="mt-2 custom-label">Jurusan </label>
            <select name="jurusan" class="form-control custom-select">
                <option value="TSM">TSM</option>
                <option value="TKR">TKR</option>
                <option value="DPB">DPB</option>
                <option value="TEI">TEI</option>
                <option value="RPL">RPL</option>
                <option value="DPIB">DPIB</option>
                <option value="TPTL">TPTL</option>
                <option value="KULINER">KULINER</option>
            </select>

            <input type="submit" value="Tambahkan" class="form-control mt-2 btn btn-primary mt-3" style="background-color: #2F578A; color:#ffff;">
            <a href="{{ route('kelas.index') }}" class="btn form-control mt-3 btn-back"
            style="background:transparent; color:#2F578A; border:1.5px solid #FAB95B; color:#FF8C00; border-radius:6px; padding:5px 12px;"
            onmouseover="this.style.background='#FAB95B'; this.style.color='#fff';"
            onmouseout="this.style.background='transparent'; this.style.color='#FAB95B';">Kembali</a>
        </form>
    </div>
@endsection