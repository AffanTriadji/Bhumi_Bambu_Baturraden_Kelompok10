@extends('layouts.dashboard')

@section('title', 'Tambah Tenda')
@section('page_title', 'Tambah Unit Tenda')
@section('page_subtitle', 'Tambahkan unit lahan tenda baru')

@section('header_actions')
    <a href="{{ route('operasional.tents.index') }}" class="btn btn-outline">
        Kembali
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2 class="heading-md">Form Tambah Tenda</h2>
            <p class="text-sm text-muted">
                Lengkapi informasi unit tenda baru.
            </p>
        </div>
    </div>

    <form action="{{ route('operasional.tents.store') }}" method="POST">
        @csrf

        <div class="form-group mb-4">
            <label for="tent_number">Nomor Tenda</label>
            <input type="text" id="tent_number" name="tent_number"
                value="{{ old('tent_number') }}"
                placeholder="Contoh: T-11" required>
        </div>

        <div class="form-group mb-4">
            <label for="name">Nama Tenda</label>
            <input type="text" id="name" name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Lahan Tenda Bambu 11" required>
        </div>

        <div class="form-group mb-4">
            <label for="capacity">Kapasitas (orang)</label>
            <input type="number" id="capacity" name="capacity"
                min="1" value="{{ old('capacity', 4) }}" required>
        </div>

        <div class="form-group mb-4">
            <label for="status">Status Tenda</label>
            <select id="status" name="status" required>
                <option value="kosong"
                    {{ old('status', 'kosong') == 'kosong' ? 'selected' : '' }}>
                    Kosong
                </option>
                <option value="penuh"
                    {{ old('status') == 'penuh' ? 'selected' : '' }}>
                    Penuh
                </option>
                <option value="maintenance"
                    {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" rows="4"
                placeholder="Catatan kondisi tenda">{{ old('notes') }}</textarea>
        </div>

        <div class="row-wrap">
            <button type="submit" class="btn btn-primary">
                Simpan Tenda
            </button>

            <a href="{{ route('operasional.tents.index') }}"
                class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
