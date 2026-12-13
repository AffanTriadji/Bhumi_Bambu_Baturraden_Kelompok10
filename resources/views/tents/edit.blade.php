@extends('layouts.dashboard')

@section('title', 'Edit Tenda')
@section('page_title', 'Edit Data Tenda')
@section('page_subtitle', 'Perbarui informasi unit lahan tenda')

@section('header_actions')
    <a href="{{ route('operasional.tents.index') }}" class="btn btn-outline">
        Kembali
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="heading-md">Edit Informasi Tenda</h2>
            <p class="text-sm text-muted">
                Perbarui data tenda {{ $tent->tent_number }}.
            </p>
        </div>
    </div>

    <form action="{{ route('operasional.tents.update', $tent) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label for="tent_number">Nomor Tenda</label>
            <input
                type="text"
                id="tent_number"
                name="tent_number"
                value="{{ old('tent_number', $tent->tent_number) }}"
                required
            >
        </div>

        <div class="form-group mb-4">
            <label for="name">Nama Tenda</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $tent->name) }}"
                required
            >
        </div>

        <div class="form-group mb-4">
            <label for="capacity">Kapasitas (orang)</label>
            <input
                type="number"
                id="capacity"
                name="capacity"
                min="1"
                value="{{ old('capacity', $tent->capacity) }}"
                required
            >
        </div>

        <div class="form-group mb-4">
            <label for="status">Status Tenda</label>
            <select id="status" name="status" required>
                <option value="kosong"
                    {{ old('status', $tent->status) == 'kosong' ? 'selected' : '' }}>
                    Kosong
                </option>
                <option value="penuh"
                    {{ old('status', $tent->status) == 'penuh' ? 'selected' : '' }}>
                    Penuh
                </option>
                <option value="maintenance"
                    {{ old('status', $tent->status) == 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="notes">Catatan</label>
            <textarea
                id="notes"
                name="notes"
                rows="4"
            >{{ old('notes', $tent->notes) }}</textarea>
        </div>

        <div class="row-wrap">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('operasional.tents.index') }}"
               class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
