@extends('layouts.public')
 
@section('title', 'Katalog Paket Wisata | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<section class="container" style="padding-top: 44px; padding-bottom: 28px; border-bottom: 1px solid var(--border);">
    <div class="row-between" style="align-items: flex-end;">
        <div style="max-width: 560px;">
            <p class="eyebrow">Pilihan Wisata</p>
            <h1 class="heading-xl mt-1">Katalog Paket Wisata</h1>
            <p class="text-sm text-muted mt-2">
                Pilih paket Camping Ground untuk bermalam di 10 lahan tenda eksklusif atau paket Outbound &amp; Gathering untuk rombongan sekolah dan instansi.
            </p>
        </div>
 
        <form method="GET" action="{{ route('packages.catalog') }}" class="row-wrap">
            <input type="hidden" name="category" value="{{ $category }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari paket..." class="form-control" style="width: 240px;">
            <button type="submit" class="btn btn-primary btn-pill">Cari</button>
        </form>
    </div>
 
    <div class="tabs mt-6">
        <a href="{{ route('packages.catalog', ['category' => 'all', 'q' => $search]) }}" class="tab-link {{ $category === 'all' ? 'active' : '' }}">Semua Paket</a>
        <a href="{{ route('packages.catalog', ['category' => 'camping_ground', 'q' => $search]) }}" class="tab-link {{ $category === 'camping_ground' ? 'active' : '' }}">Camping Ground</a>
        <a href="{{ route('packages.catalog', ['category' => 'outbound_gathering', 'q' => $search]) }}" class="tab-link {{ $category === 'outbound_gathering' ? 'active' : '' }}">Outbound &amp; Gathering</a>
    </div>
</section>
 
<section class="container page-section">
    @if ($packages->isEmpty())
        <div class="card card-pad text-center" style="max-width: 480px; margin: 0 auto; padding: 48px 28px;">
            <h2 class="heading-md">Paket tidak ditemukan</h2>
            <p class="text-sm text-muted mt-2">Ubah kata kunci pencarian atau pilih kategori lain untuk melihat paket yang tersedia.</p>
            <a href="{{ route('packages.catalog') }}" class="btn btn-primary btn-pill mt-6">Tampilkan Semua Paket</a>
        </div>
    @else
        <div class="pkg-grid-2">
            @foreach ($packages as $package)
                <article class="pkg-card">
                    <a href="{{ route('packages.show', $package) }}" class="pkg-card-media">
                        <img src="{{ $package->image ?: asset('images/pkg-camping.jpg') }}" alt="{{ $package->name }}">
                    </a>
                    <div class="pkg-card-body">
                        <p class="eyebrow">
                            {{ $package->categoryLabel() }} | {{ $package->duration }} | {{ $package->min_capacity }}–{{ $package->max_capacity }} Orang
                        </p>
                        <h2 class="heading-lg mt-2">
                            <a href="{{ route('packages.show', $package) }}">{{ $package->name }}</a>
                        </h2>
                        <p class="text-sm text-muted mt-2">{{ $package->description }}</p>
 
                        @if (!empty($package->facilities))
                            <div class="row-wrap mt-4 text-xs text-body" style="gap: 8px 16px;">
                                @foreach (array_slice($package->facilities, 0, 4) as $fac)
                                    <span>&check; {{ $fac }}</span>
                                @endforeach
                            </div>
                        @endif
 
                        <div class="pkg-card-footer mt-6">
                            <div>
                                <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.08em;">
                                    {{ $package->isOutbound() ? 'Tarif per peserta' : 'Mulai per malam' }}
                                </p>
                                <p class="text-xl font-bold tabular mt-1">
                                    {{ $package->formattedPrice() }}
                                    <span class="text-xs font-medium text-subtle">{{ $package->priceUnitLabel() }}</span>
                                </p>
                            </div>
                            <a href="{{ route('packages.show', $package) }}" class="btn btn-primary btn-sm btn-pill">Pesan &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
