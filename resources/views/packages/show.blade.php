@extends('layouts.public')
 
@section('title', $package->name . ' | Bhumi Bambu Baturraden')
 
@section('content')
<section class="container" style="padding-top: 32px; padding-bottom: 56px;">
    <a href="{{ route('packages.catalog') }}" class="text-xs font-semibold text-muted" style="letter-spacing: 0.08em; text-transform: uppercase;">
        &larr; Kembali ke semua paket
    </a>
 
    <div class="mt-4 mb-6">
        <p class="eyebrow">Pilihan Wisata | {{ $package->categoryLabel() }}</p>
        <h1 class="heading-xl mt-1">{{ $package->name }}</h1>
        <p class="text-base text-muted mt-2" style="max-width: 680px;">{{ $package->description }}</p>
    </div>
 
    {{-- Bento 3-Photo Gallery --}}
    <div class="bento-gallery mb-6">
        <div class="bento-main">
            <img src="{{ $package->image ?: asset('images/pkg-camping.jpg') }}" alt="{{ $package->name }}">
        </div>
        <div class="bento-side">
            <div class="bento-side-item">
                <img src="{{ $package->isOutbound() ? asset('images/spot-bambu.jpg') : asset('images/spot-curug.jpg') }}" alt="Suasana alami Bhumi Bambu">
            </div>
            <div class="bento-side-item">
                <img src="{{ $package->isOutbound() ? asset('images/spot-kracakan.jpg') : asset('images/hero-bhumi-bambu.jpg') }}" alt="Kawasan Wisata Bhumi Bambu Baturraden">
            </div>
        </div>
    </div>
 
    <div class="two-col-main mt-6">
        <div class="stack-lg">
            <div class="card card-pad">
                <div class="spec-grid" style="border: none; padding: 0;">
                    <div>
                        <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.06em;">Durasi</p>
                        <p class="font-semibold mt-1">{{ $package->duration }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.06em;">Kapasitas</p>
                        <p class="font-semibold tabular mt-1">{{ $package->min_capacity }}–{{ $package->max_capacity }} Tamu</p>
                    </div>
                    <div>
                        <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.06em;">Check-In</p>
                        <p class="font-semibold tabular mt-1">{{ $package->check_in_time }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.06em;">Check-Out</p>
                        <p class="font-semibold tabular mt-1">{{ $package->check_out_time }}</p>
                    </div>
                </div>
            </div>
 
            @if (!empty($package->facilities))
                <div>
                    <div class="row-between mb-4">
                        <h2 class="heading-md">Fasilitas Termasuk</h2>
                        <span class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.08em;">Semua Inklusif</span>
                    </div>
                    <ul class="facility-grid">
                        @foreach ($package->facilities as $facility)
                            <li class="facility-item">
                                <span class="text-pine font-bold">&check;</span>
                                <span>{{ $facility }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
 
        <div class="sticky-box">
            <div class="card card-pad stack-md" style="box-shadow: var(--shadow-md);">
                <div class="row-between divider-bottom" style="align-items: flex-end;">
                    <div>
                        <p class="text-xs text-subtle" style="text-transform: uppercase; letter-spacing: 0.08em;">Mulai Dari</p>
                        <p class="text-2xl font-bold tabular mt-1">
                            {{ $package->formattedPrice() }}
                            <span class="text-xs font-medium text-subtle">{{ $package->priceUnitLabel() }}</span>
                        </p>
                    </div>
                    <span class="badge badge-green">{{ $package->duration }}</span>
                </div>
 
                <div>
                    <label for="checkDateInput" class="form-label" style="display: block; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.06em;">Cek ketersediaan tanggal</label>
                    <form method="GET" action="{{ route('packages.show', $package) }}" class="row">
                        <input id="checkDateInput" type="date" name="date" value="{{ $checkDate }}" min="{{ now()->toDateString() }}" class="form-control tabular" style="flex: 1;">
                        <button type="submit" class="btn btn-outline">Periksa</button>
                    </form>
 
                    <div class="alert {{ $isAvailable ? 'alert-success' : 'alert-danger' }} mt-3" style="padding: 12px 14px;">
                        <div class="text-xs">
                            <p class="font-semibold">{{ \Carbon\Carbon::parse($checkDate)->translatedFormat('d F Y') }}</p>
                            <p class="mt-1">{{ $availabilityLabel }}</p>
                        </div>
                    </div>
                </div>
 
                <div class="sub-box text-xs text-body">
                    <p class="font-semibold text-ink mb-1">Pilihan Skema Pembayaran</p>
                    <p>DP 50% saat pemesanan daring dengan pelunasan via QRIS, Tunai, atau Transfer di front desk saat check-in, atau pelunasan penuh 100% di awal.</p>
                </div>
 
                @if ($isAvailable)
                    @php
                        $bookingUrl = \Illuminate\Support\Facades\Route::has('visitor.reservations.create')
                            ? route('visitor.reservations.create', ['package' => $package->id, 'date' => $checkDate])
                            : route('login');
                    @endphp
                    @auth
                        @if (auth()->user()->role === 'visitor')
                            <a href="{{ $bookingUrl }}" class="btn btn-primary btn-lg btn-block btn-pill">
                                Lanjutkan Reservasi &rarr;
                            </a>
                        @else
                            <div class="sub-box text-xs text-body">
                                Anda masuk sebagai <strong>{{ auth()->user()->roleLabel() }}</strong>. Pemesanan paket daring hanya tersedia melalui akun Pengunjung.
                            </div>
                        @endif
                    @else
                        <div class="stack-sm">
                            <a href="{{ $bookingUrl }}" class="btn btn-primary btn-lg btn-block btn-pill">
                                Masuk untuk Memesan Paket &rarr;
                            </a>
                            <p class="text-xs text-subtle text-center">
                                Pengunjung wajib masuk akun agar status verifikasi dan e-tiket tersimpan permanen.
                            </p>
                        </div>
                    @endauth
                @else
                    <button disabled class="btn btn-outline btn-lg btn-block btn-pill is-disabled">Kuota Tanggal Ini Penuh</button>
                @endif
            </div>
        </div>
    </div>
 
    @if ($relatedPackages->isNotEmpty())
        <div class="divider-top mt-8" style="padding-top: 40px;">
            <h2 class="heading-lg mb-6">Paket Lainnya</h2>
            <div class="pkg-grid-2">
                @foreach ($relatedPackages as $rel)
                    <a href="{{ route('packages.show', $rel) }}" class="pkg-card">
                        <div class="pkg-card-media">
                            <img src="{{ $rel->image ?: asset('images/pkg-camping.jpg') }}" alt="{{ $rel->name }}">
                        </div>
                        <div class="pkg-card-body">
                            <p class="eyebrow">{{ $rel->duration }} | {{ $rel->min_capacity }}–{{ $rel->max_capacity }} Orang</p>
                            <h3 class="heading-md mt-2">{{ $rel->name }}</h3>
                            <p class="text-sm font-bold tabular text-pine mt-3">{{ $rel->formattedPrice() }} <span class="text-xs text-subtle font-medium">{{ $rel->priceUnitLabel() }}</span></p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
