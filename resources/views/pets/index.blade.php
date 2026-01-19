@extends('layout.app')

@section('content')
<div class="container">
    <h4>Data Hewan</h4>

    <a href="{{ route('pets.create') }}" class="btn btn-success mb-3">
        + Tambah Hewan
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Hewan</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Usia</th>
                <th>Berat</th>
                <th>Pemilik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pets as $pet)
                <tr>
                    <td>{{ $pet->pet_code }}</td>
                    <td>{{ $pet->name }}</td>
                    <td>{{ $pet->type }}</td>
                    <td>{{ $pet->age }} Tahun</td>
                    <td>{{ number_format($pet->weight, 1) }} Kg</td>
                    <td>{{ $pet->owner->name }}</td>
                    <td>
                        <a href="{{ route('pets.edit',$pet->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pets.destroy',$pet->id) }}"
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