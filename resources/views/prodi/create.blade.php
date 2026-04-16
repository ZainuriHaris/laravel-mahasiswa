@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Tambah Program Studi</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('prodi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Prodi</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama prodi" required>
        </div>

        <div class="mb-3">
            <label>Fakultas</label>
            <select name="faculty_id" class="form-control" required>
                <option value="">-- Pilih Fakultas --</option>
                @foreach($faculties as $f)
                    <option value="{{ $f->id }}">{{ $f->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>

    </form>

</div>
@endsection