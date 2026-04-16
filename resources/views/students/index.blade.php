@extends('layouts.app')

@section('content')
<div class="container">

<h3>Data Mahasiswa</h3>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Tambah Mahasiswa</a>

<table class="table table-bordered" id="data-table">
<thead>
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>NIK</th>
    <th>Fakultas</th>
    <th>Prodi</th>
    <th>No HP</th>
</tr>
</thead>
<tbody>
@foreach($students as $s)
<tr>
    <td>{{ $s->nim }}</td>
    <td>{{ $s->name }}</td>
    <td>{{ $s->nik }}</td>
    <td>{{ $s->faculty->name }}</td>
    <td>{{ $s->prodi->name }}</td>
    <td>{{ $s->phone }}</td>
</tr>
@endforeach
</tbody>
</table>

</div>
@endsection