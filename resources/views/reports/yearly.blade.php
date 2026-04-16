@extends('layouts.app')

@section('content')
<h3>Laporan Tahunan</h3>

<table class="table">
@foreach($data as $d)
<tr>
    <td>{{ $d->year }}</td>
    <td>{{ $d->total }}</td>
</tr>
@endforeach
</table>
@endsection