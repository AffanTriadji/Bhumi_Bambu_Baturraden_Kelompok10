 
@section('title', 'Edit Paket Wisata')
@section('page_title', 'Edit paket wisata')
@section('page_subtitle', 'Perbarui informasi, tarif, fasilitas, atau status aktif paket')
 
@section('content')
<div class="card card-pad" style="max-width: 780px;">
    <form method="POST" action="{{ route('internal.packages.update', $package) }}" enctype="multipart/form-data" class="stack-md">
        @csrf
        @method('PUT')
        <div class="form-grid-2">
            <div class="form-group span-2">
                <label class="form-label">Nama paket</label>
                <input type="text" name="name" value="{{ old('name', $package->name) }}" required class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category" required class="form-control">
                    <option value="camping_ground" @selected(old('category', $package->category) === 'camping_ground')>Camping Ground (per malam)</option>
                    <option value="outbound_gathering" @selected(old('category', $package->category) === 'outbound_gathering')>Outbound &amp; Gathering (per peserta)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $package->price) }}" required min="10000" step="1000" class="form-control tabular">
            </div>
            <div class="form-group">
                <label class="form-label">Durasi</label>
                <input type="text" name="duration" value="{{ old('duration', $package->duration) }}" required class="form-control">
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Min. kapasitas</label>
                    <input type="number" name="min_capacity" value="{{ old('min_capacity', $package->min_capacity) }}" required min="1" class="form-control tabular">
                </div>
                <div class="form-group">
                    <label class="form-label">Maks. kapasitas</label>
                    <input type="number" name="max_capacity" value="{{ old('max_capacity', $package->max_capacity) }}" required min="1" class="form-control tabular">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Jam check-in</label>
                <input type="text" name="check_in_time" value="{{ old('check_in_time', $package->check_in_time) }}" required class="form-control tabular">
            </div>
            <div class="form-group">
                <label class="form-label">Jam check-out</label>
                <input type="text" name="check_out_time" value="{{ old('check_out_time', $package->check_out_time) }}" required class="form-control tabular">
            </div>
            <div class="form-group span-2">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" required class="form-control">{{ old('description', $package->description) }}</textarea>
            </div>
            <div class="form-group span-2">
                <label class="form-label">Fasilitas (satu baris per item)</label>
                <textarea name="facilities_text" rows="4" class="form-control">{{ old('facilities_text', implode("\n", $package->facilities ?? [])) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti foto paket (opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Path / URL gambar</label>
                <input type="text" name="image_url" value="{{ old('image_url', $package->image) }}" class="form-control">
            </div>
            <div class="span-2">
                <label class="row text-xs text-body" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active))>
                    <span>Aktif di katalog publik</span>
                </label>
            </div>
        </div>
        <div class="row-end divider-top">
            <a href="{{ route('internal.packages.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui paket</button>
        </div>
    </form>
</div>
@endsection
