@extends('layouts.app')

@section('content')
<h2>Tambah Pelajar</h2>

<form action="{{ route('pelajar.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>No Matrik</label>
        <input type="text" name="no_matrik" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>CGPA</label>
        <input type="number" step="0.01" name="cgpa" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('pelajar.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
