@extends('layout.app')

@section('content')
<div class="container">
    <h4>Edit Pemilik</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('owners.update',$owner->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $owner->name }}" required>
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ $owner->phone }}" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="verified"
                {{ $owner->verified ? 'checked' : '' }}>
            <label class="form-check-label">Nomor Terverifikasi</label>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('owners.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
