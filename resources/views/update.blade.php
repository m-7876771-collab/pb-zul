@extends('layouts.app')

@section('content')
<h2>Kemaskini Pelajar</h2>

<form action="{{ route('pelajar.update', $pelajar->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $pelajar->nama }}" required>
    </div>
    <div class="mb-3">
        <label>No Matrik</label>
        <input type="text" name="no_matrik" class="form-control" value="{{ $pelajar->no_matrik }}" required>
    </div>
    <div class="mb-3">
        <label>CGPA</label>
        <input type="number" step="0.01" name="cgpa" class="form-control" value="{{ $pelajar->cgpa }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Kemaskini</button>
    <a href="{{ route('pelajar.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
