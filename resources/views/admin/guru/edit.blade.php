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
        <h1 class="mt-4 custom-card-header">Edit Data Guru</h1>

        <form action="{{ route('guru.update', $guru->id)}}" method="post">
            @csrf
            @method('PUT')

            <label class="mt-2 custom-label">Nama</label>
            <input class="form-control mt-2 custom-input" type="text" name="nama_guru" id="" required value="{{$guru->nama_guru}}">

            <label class="mt-2 custom-label">NIP</label>
            <input class="form-control mt-2 custom-input" type="number" name="nip" id="" required value="{{$guru->nip}}">

            <label class="mt-2 custom-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control custom-select">
                <option value="Laki-Laki" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Laki-Laki' ? 'selected' : '' }} >Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>

            <label class="mt-2 custom-label">No Telpon</label>
            <input class="form-control mt-2 custom-input" type="number" name="no_telp" id="" required value="{{$guru->no_telp}}">

            <input type="submit" value="Tambahkan" class="form-control mt-2 btn btn-primary mt-3" style="background-color: #2F578A; color:#ffff;">
            <a href="{{ route('guru.index', ['id_guru' => $guru->id]) }}" class="btn form-control mt-3 btn-back"
            style="background:transparent; color:#2F578A; border:1.5px solid #FAB95B; color:#FF8C00; border-radius:6px; padding:5px 12px;"
            onmouseover="this.style.background='#FAB95B'; this.style.color='#fff';"
            onmouseout="this.style.background='transparent'; this.style.color='#FAB95B';">Kembali</a>
            
        </form>

    </div>
@endsection