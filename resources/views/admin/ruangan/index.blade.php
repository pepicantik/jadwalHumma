@extends('layout.app')
@section('content')
<body>
    <div class="container">
        <h1 class="mt-5">Data Ruangan</h1>
        <a href="{{ route('ruangan.create')}}" class="btn btn-primary mt-4 me-2" type="button" value="Peminjaman"
        style="background:transparent; color:#2C5EAD; border:1.5px solid #2C5EAD; border-radius:6px; padding:5px 12px;"
        onmouseover="this.style.background='#2C5EAD'; this.style.color='#fff';"
        onmouseout="this.style.background='transparent'; this.style.color='#2C5EAD';">Tambahkan</a>
        <div  style="overflow-x: auto;">
        <table class="table table-bordered mt-3 text-center">
        <tr style="background-color: #2C5EAD;">
            <th class="text-white">No</th>
            <th class="text-white">Nama Ruangan</th>
            <th class="text-white">Aksi</th>
        </tr>

        @foreach ($ruangan as $no => $r) 
        <tr>
            <td>{{$no + 1}}</td>
            <td>{{$r ->nama_ruangan}}</td>
            <td>
                <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('ruangan.edit', $r->id)}}" class="btn btn-warning"
                style="background:#FEF3DC; color:#F45B26; border:none; border-radius:6px; padding:5px 12px;">Edit</a>
                <form action="{{ route('ruangan.destroy', $r->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                    style="background:#faddda; color:#C00707; border:none; border-radius:6px; padding:5px 12px;">
                        Hapus
                    </button>
                </form>
                </div>
            </td>
        </tr>
        @endforeach
        </table>
    </div>
@endsection