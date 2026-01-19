@extends('layout.app')

@section('content')
<div class="container">
    <h4>Tambah Pemeriksaan</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('checkups.update', $checkup->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Hewan</label>
            <select name="pet_id" class="form-control" required>
                <option value="">-- Pilih Hewan --</option>
                @foreach ($pets as $pet)
                    <option value="{{ $pet->id }}"
                        {{ old('pet_id', $checkup->pet_id) == $pet->id ? 'selected' : '' }}>
                        {{ $pet->name }} - {{ $pet->owner->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jenis Perawatan</label>
            <select name="treatment_id" class="form-control" required>
                <option value="">-- Pilih Treatment --</option>
                @foreach ($treatments as $treatment)
                    <option value="{{ $treatment->id }}"
                        {{ old('treatment_id', $checkup->treatment_id) == $treatment->id ? 'selected' : '' }}>
                        {{ $treatment->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pemeriksaan</label>
            <input type="date"
                name="checkup_date"
                class="form-control"
                value="{{ old('checkup_date', $checkup->checkup_date) }}"
                required>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="note" class="form-control">{{ old('note', $checkup->note) }}</textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('checkups.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
