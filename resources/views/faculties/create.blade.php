@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Tambah Fakultas</h3>

    <form action="{{ route('faculties.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Fakultas</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama fakultas">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection