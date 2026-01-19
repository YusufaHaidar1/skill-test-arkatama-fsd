@extends('layout.app')

@section('content')
<div class="container">
    <h4>Tambah Pemilik</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('owners.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nama Pemilik</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No. Telepon</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="verified" id="verified">
            <label class="form-check-label" for="verified">
                Nomor Terverifikasi
            </label>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('owners.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
