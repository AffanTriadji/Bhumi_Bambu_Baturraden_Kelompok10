@extends('layouts.dashboard')
 
@section('title', 'Manajemen Paket Wisata')
@section('page_title', 'Manajemen paket wisata')
@section('page_subtitle', 'Kelola daftar paket Camping Ground dan Outbound & Gathering di katalog publik')
 
@section('header_actions')
    <div class="row-wrap">
        <a href="{{ route('packages.catalog') }}" target="_blank" class="btn btn-outline btn-sm">Lihat katalog &nearr;</a>
        <a href="{{ route('internal.packages.create') }}" class="btn btn-primary btn-sm">+ Tambah paket</a>
    </div>
@endsection
 
@section('content')
<div class="stack-lg">
    <div class="tabs-bar">
        <div class="tabs">
            <a href="{{ route('internal.packages.index', ['category' => 'all']) }}" class="tab-link {{ $category === 'all' ? 'active' : '' }}">Semua ({{ $packages->count() }})</a>
            <a href="{{ route('internal.packages.index', ['category' => 'camping_ground']) }}" class="tab-link {{ $category === 'camping_ground' ? 'active' : '' }}">Camping Ground</a>
            <a href="{{ route('internal.packages.index', ['category' => 'outbound_gathering']) }}" class="tab-link {{ $category === 'outbound_gathering' ? 'active' : '' }}">Outbound &amp; Gathering</a>
        </div>
    </div>
 
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Paket wisata</th>
                        <th>Kategori</th>
                        <th class="text-right">Harga</th>
                        <th>Kapasitas &amp; durasi</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        <tr>
                            <td>
                                <div class="row">
                                    <img src="{{ $package->image ?: asset('images/pkg-camping.jpg') }}" class="thumb-sm" alt="">
                                    <div>
                                        <p class="font-semibold">{{ $package->name }}</p>
                                        <p class="text-xs text-subtle tabular">{{ $package->reservations_count }} reservasi</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-body">{{ $package->categoryLabel() }}</td>
                            <td class="text-right font-semibold tabular nowrap">
                                {{ $package->formattedPrice() }}
                                <span class="text-xs font-medium text-subtle">{{ $package->priceUnitLabel() }}</span>
                            </td>
                            <td class="text-xs text-muted tabular">
                                <p class="font-semibold text-ink">{{ $package->min_capacity }}–{{ $package->max_capacity }} orang</p>
                                <p>{{ $package->duration }}</p>
                            </td>
                            <td>
                                <span class="badge {{ $package->is_active ? 'badge-green' : 'badge-neutral' }}">
                                    {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-right nowrap">
                                <div class="row-end">
                                    <a href="{{ route('internal.packages.edit', $package) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('internal.packages.destroy', $package) }}"
                                          onsubmit="return confirmFormSubmit(this, 'Hapus paket wisata?', 'Paket tanpa riwayat akan dihapus permanen. Paket dengan riwayat akan dinonaktifkan.', 'Lanjutkan', 'danger')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada data paket wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
