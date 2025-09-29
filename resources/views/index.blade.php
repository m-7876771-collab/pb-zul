@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Senarai Pelajar & CGPA</h2>
    <a href="{{ route('pelajar.create') }}" class="btn btn-primary">+ Tambah Pelajar</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No Matrik</th>
            <th>CGPA</th>
            <th>Tindakan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pelajars as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->no_matrik }}</td>
            <td>{{ $p->cgpa }}</td>
            <td>
                <a href="{{ route('pelajar.edit', $p->id) }}" class="btn btn-warning btn-sm">Kemaskini</a>
                <form action="{{ route('pelajar.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Padam rekod ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Padam</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $pelajars->links() }}
@endsection
