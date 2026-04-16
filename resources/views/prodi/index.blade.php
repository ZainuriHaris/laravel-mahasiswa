@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Data Program Studi</h3>
<a href="{{ route('prodi.create') }}" class="btn btn-primary mb-3">
    Tambah
</a>
    <table class="table table-bordered" id="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Prodi</th>
                <th>Fakultas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prodis as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->faculty->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection