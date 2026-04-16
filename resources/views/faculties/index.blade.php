@extends('layouts.app')

@section('content')
<h3>Fakultas</h3>

<a href="{{ route('faculties.create') }}" class="btn btn-primary">Tambah</a>

<ul>
@foreach($faculties as $f)
<li>{{ $f->name }}</li>
@endforeach
</ul>
@endsection