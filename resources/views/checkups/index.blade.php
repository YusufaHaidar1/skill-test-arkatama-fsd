@extends('layout.app')

@section('content')
<div class="container">
    <h4>Data Pemeriksaan</h4>

    <a href="{{ route('checkups.create') }}" class="btn btn-success mb-3">
        + Tambah Pemeriksaan
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Hewan</th>
                <th>Pemilik</th>
                <th>Perawatan</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($checkups as $c)
            <tr>
                <td>{{ $c->checkup_date }}</td>
                <td>{{ $c->pet->name }}</td>
                <td>{{ $c->pet->owner->name }}</td>
                <td>{{ $c->treatment->name }}</td>
                <td>{{ $c->note }}</td>
                <td>
                    <a href="{{ route('checkups.edit',$c->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('checkups.destroy',$c->id) }}"
                        method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
