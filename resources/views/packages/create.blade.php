@extends('layouts.dashboard')
 
@section('title', 'Tambah Paket Wisata')
@section('page_title', 'Tambah paket wisata')
@section('page_subtitle', 'Tambahkan paket baru ke katalog publik Bhumi Bambu')
 
@section('content')
<div class="card card-pad" style="max-width: 780px;">
    <form method="POST" action="{{ route('internal.packages.store') }}" enctype="multipart/form-data" class="stack-md">
        @csrf
        <div class="form-grid-2">
            <div class="form-group span-2">
                <label class="form-label">Nama paket</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Camping Ground Lembah Bambu" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category" required class="form-control">
                    <option value="camping_ground" @selected(old('category') === 'camping_ground')>Camping Ground (per malam)</option>
                    <option value="outbound_gathering" @selected(old('category') === 'outbound_gathering')>Outbound &amp; Gathering (per peserta)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" required min="10000" step="1000" placeholder="350000" class="form-control tabular">
            </div>
            <div class="form-group">
                <label class="form-label">Durasi</label>
                <input type="text" name="duration" value="{{ old('duration', 'Per Malam (1–7 Malam)') }}" required class="form-control">
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Min. kapasitas</label>
                    <input type="number" name="min_capacity" value="{{ old('min_capacity', 2) }}" required min="1" class="form-control tabular">
                </div>
                <div class="form-group">
                    <label class="form-label">Maks. kapasitas</label>
                    <input type="number" name="max_capacity" value="{{ old('max_capacity', 6) }}" required min="1" class="form-control tabular">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Jam check-in</label>
                <input type="text" name="check_in_time" value="{{ old('check_in_time', '14:00 WIB') }}" required class="form-control tabular">
            </div>
            <div class="form-group">
                <label class="form-label">Jam check-out</label>
                <input type="text" name="check_out_time" value="{{ old('check_out_time', '12:00 WIB') }}" required class="form-control tabular">
            </div>
            <div class="form-group span-2">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" required class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="form-group span-2">
                <label class="form-label">Fasilitas (satu baris per item)</label>
                <textarea name="facilities_text" rows="4" class="form-control">{{ old('facilities_text') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Unggah foto paket (opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Atau path / URL gambar (opsional)</label>
                <input type="text" name="image_url" value="{{ old('image_url') }}" placeholder="/images/pkg-camping.jpg" class="form-control">
            </div>
            <div class="span-2">
                <label class="row text-xs text-body" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Tampilkan di katalog publik</span>
                </label>
            </div>
        </div>
        <div class="row-end divider-top">
            <a href="{{ route('internal.packages.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan paket</button>
        </div>
    </form>
</div>
@endsection
