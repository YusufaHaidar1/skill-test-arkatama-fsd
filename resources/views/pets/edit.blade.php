@extends('layout.app')

@section('content')
<div class="container">
    <h4>Edit Hewan</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('pets.update',$pet->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Input Data Hewan</label>
            <input type="text" name="pet_raw" class="form-control"
                value="{{ $pet->name }} {{ $pet->type }} {{ $pet->age }}Th {{ $pet->weight }}kg">
        </div>

        <div class="mb-3">
            <label>Pemilik</label>
            <select name="owner_id" class="form-control">
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}"
                        {{ $pet->owner_id == $owner->id ? 'selected' : '' }}>
                        {{ $owner->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
