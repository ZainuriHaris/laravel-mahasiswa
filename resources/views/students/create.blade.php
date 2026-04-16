@extends('layouts.app')

@section('content')
<div class="container">

<h3>Tambah Mahasiswa</h3>

<form method="POST" action="{{ route('students.store') }}">
@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Nama">
<input type="text" name="nik" class="form-control mb-2" placeholder="NIK">
<textarea name="address" class="form-control mb-2" placeholder="Alamat"></textarea>

<input type="text" name="birth_place" class="form-control mb-2" placeholder="Tempat Lahir">
<input type="date" name="birth_date" class="form-control mb-2">

<select name="gender" class="form-control mb-2">
    <option value="">Pilih Jenis Kelamin</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select>

<input type="text" name="phone" class="form-control mb-2" placeholder="No HP">
<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<!-- Fakultas -->
<select name="faculty_id" id="faculty" class="form-control mb-2">
    <option value="">Pilih Fakultas</option>
    @foreach($faculties as $f)
        <option value="{{ $f->id }}">{{ $f->name }}</option>
    @endforeach
</select>

<!-- Prodi -->
<select name="prodi_id" id="prodi" class="form-control mb-2">
    <option value="">Pilih Prodi</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>

</div>

<script>
document.getElementById('faculty').addEventListener('change', function(){
    let id = this.value;

    fetch('/get-prodi/' + id)
    .then(res => res.json())
    .then(data => {
        let prodi = document.getElementById('prodi');
        prodi.innerHTML = '<option>Pilih Prodi</option>';

        data.forEach(item => {
            prodi.innerHTML += `<option value="${item.id}">${item.name}</option>`;
        });
    });
});
</script>

@endsection