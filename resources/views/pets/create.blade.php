@extends('layout.app')

@section('content')
<div class="container">
    <h4>Tambah Data Hewan</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <form method="POST" action="{{ route('pets.store') }}">
        @csrf

        <div class="mb-3">
            <label>Input Data Hewan</label>
            <input type="text" name="pet_raw" class="form-control"
                   placeholder="Milo Kucing 2Th 4.5kg" required>
        </div>

        <div class="mb-3">
            <label>Pemilik</label>
            <select name="owner_id" class="form-control" required>
                <option value="">-- Pilih Pemilik --</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection