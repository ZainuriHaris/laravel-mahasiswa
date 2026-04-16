@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Dashboard</h3>

    <div class="row">

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Total Mahasiswa</h5>
                <h3>{{ $totalMahasiswa }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Total Fakultas</h5>
                <h3>{{ $totalFakultas }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h5>Total Prodi</h5>
                <h3>{{ $totalProdi }}</h3>
            </div>
        </div>

    </div>
</div>
@endsection