@extends('layout.app')

@section('content')
<div class="container">
    <h4>Data Pemilik</h4>

    <a href="{{ route('owners.create') }}" class="btn btn-success mb-3">
        + Tambah Pemilik
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No. Telepon</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($owners as $owner)
            <tr>
                <td>{{ $owner->name }}</td>
                <td>{{ $owner->phone }}</td>
                <td>
                    @if ($owner->verified)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-danger">Not Verified</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('owners.edit',$owner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('owners.destroy',$owner->id) }}"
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
