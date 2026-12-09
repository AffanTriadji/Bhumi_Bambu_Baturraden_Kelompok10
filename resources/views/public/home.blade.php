@extends('layouts.public')
 
@section('title', 'Wisata Bhumi Bambu Baturraden | Camping Ground & Outbound Gathering')
 
@section('content')
{{-- 1. Hero Utama (Figma Centered Sanctuary Hero) --}}
<section class="hero">
    <div class="hero-bg">
        <img src="{{ asset('images/hero-bhumi-bambu.jpg') }}" onerror="this.src='{{ asset('images/pkg-camping.jpg') }}'" alt="Suasana Wisata Bhumi Bambu Baturraden">
        <div class="hero-overlay"></div>
    </div>
 
    <div class="container hero-body">
        <div class="hero-content">
            <span class="hero-pill">Ekowisata &amp; Riverside Sanctuary</span>
            <h1 class="heading-hero">
                Ketenangan Alami di Lereng Slamet
            </h1>
            <p class="hero-lead">
                Kawasan wisata curug alami, 10 lahan camping ground di tengah hutan bambu, serta area outbound rombongan di Desa Karangsalam, Baturraden.
            </p>
            <div class="hero-actions">
                <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : '#pilihan-paket' }}" class="btn btn-light btn-lg btn-pill">
                    Jelajahi Paket
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-hero-ghost btn-lg btn-pill">Daftar Akun Pengunjung</a>
                @else
                    @php $homeDash = auth()->user()->dashboardRouteName(); @endphp
                    <a href="{{ \Illuminate\Support\Facades\Route::has($homeDash) ? route($homeDash) : route('home') }}" class="btn btn-hero-ghost btn-lg btn-pill">
                        {{ auth()->user()->role === 'visitor' ? 'Reservasi Saya' : 'Buka Dashboard' }}
                    </a>
                @endguest
            </div>
        </div>
    </div>
 
    <div class="hero-strip">
        <div class="container hero-strip-grid">
            <div>
                <p class="text-xs" style="color: rgba(236, 231, 220, 0.68);">Ketersediaan lahan tenda</p>
                <p class="font-semibold tabular mt-1">{{ $availableTentsCount }} dari {{ $totalTentsCount }} lahan siap pakai</p>
            </div>
            <div>
                <p class="text-xs" style="color: rgba(236, 231, 220, 0.68);">Layanan reservasi daring</p>
                <p class="font-semibold mt-1">Camping Ground &amp; Outbound Gathering</p>
            </div>
            <div>
                <p class="text-xs" style="color: rgba(236, 231, 220, 0.68);">Skema pembayaran</p>
                <p class="font-semibold mt-1">DP 50% atau Lunas 100% (QRIS / BRI)</p>
            </div>
            <div class="row" style="justify-content: flex-end;">
                <a href="#pilihan-paket" class="text-xs font-semibold" style="color: var(--teak-400); letter-spacing: 0.04em;">
                    Lihat 2 paket utama &darr;
                </a>
            </div>
        </div>
    </div>
</section>
 
{{-- 2. Rekomendasi Paket (2 Kartu Bersebelahan persis Figma) --}}
<section id="pilihan-paket" class="container page-section">
    <div class="row-between mb-6" style="align-items: flex-end;">
        <div>
            <p class="eyebrow">Pilihan Wisata</p>
            <h2 class="heading-xl mt-1">Rekomendasi Paket</h2>
        </div>
        <p class="text-sm text-muted" style="max-width: 340px;">
            Setiap pengalaman dirancang intim untuk menghadirkan ketenangan bersama alam dan transparansi pemesanan daring.
        </p>
    </div>
 
    <div class="pkg-grid-2">
        @foreach ($featuredPackages as $pkg)
            @php $pkgUrl = \Illuminate\Support\Facades\Route::has('packages.show') ? route('packages.show', $pkg) : '#'; @endphp
            <article class="pkg-card">
                <a href="{{ $pkgUrl }}" class="pkg-card-media">
                    <img src="{{ $pkg->image ?: asset('images/pkg-camping.jpg') }}" alt="{{ $pkg->name }}">
                </a>
                <div class="pkg-card-body">
                    <p class="eyebrow">
                        {{ $pkg->duration }} | {{ $pkg->min_capacity }}–{{ $pkg->max_capacity }} Tamu
                    </p>
                    <h3 class="heading-lg mt-2">
                        <a href="{{ $pkgUrl }}">{{ $pkg->name }}</a>
                    </h3>
                    <p class="text-sm text-muted mt-2">{{ $pkg->description }}</p>
 
                    <div class="pkg-card-footer mt-6">
                        <div>
                            <p class="text-xs text-subtle" style="letter-spacing: 0.08em; text-transform: uppercase;">Mulai</p>
                            <p class="text-xl font-bold tabular mt-1">
                                {{ $pkg->formattedPrice() }}
                                <span class="text-xs font-medium text-subtle">{{ $pkg->priceUnitLabel() }}</span>
                            </p>
                        </div>
                        <a href="{{ $pkgUrl }}" class="text-sm font-bold text-pine" style="letter-spacing: 0.06em; text-transform: uppercase;">
                            Pesan &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
 
{{-- 3. Koleksi Lanskap - Sudut Ketenangan (3 Kartu Vertikal persis Figma) --}}
<section class="band-linen page-section">
    <div class="container">
        <div class="text-center mb-6">
            <p class="eyebrow">Koleksi Lanskap</p>
            <h2 class="heading-xl mt-1">Sudut Ketenangan</h2>
        </div>
 
        <div class="spot-grid-3 mt-6">
            <article class="stack-sm">
                <a href="{{ route('spots') }}" class="spot-portrait-frame">
                    <img src="{{ asset('images/spot-bambu.jpg') }}" alt="Terasering Jalur Bambu Bhumi Bambu">
                </a>
                <div class="row-between">
                    <h3 class="heading-sm">Terasering Jalur Bambu</h3>
                    <span class="text-xs text-subtle mono">01</span>
                </div>
                <p class="text-xs text-muted">Jalur setapak berbatu di antara rumpun bambu rindang di lereng Gunung Slamet.</p>
            </article>
 
            <article class="stack-sm">
                <a href="{{ route('spots') }}" class="spot-portrait-frame">
                    <img src="{{ asset('images/spot-curug.jpg') }}" alt="Curug & Sungai Alami Berbatu">
                </a>
                <div class="row-between">
                    <h3 class="heading-sm">Curug &amp; Sungai Alami</h3>
                    <span class="text-xs text-subtle mono">02</span>
                </div>
                <p class="text-xs text-muted">Air pegunungan jernih dengan gemericik alami yang menenangkan di tengah kawasan.</p>
            </article>
 
            <article class="stack-sm">
                <a href="{{ route('spots') }}" class="spot-portrait-frame">
                    <img src="{{ asset('images/spot-kracakan.jpg') }}" alt="Curug Kracakan & Area Rombongan">
                </a>
                <div class="row-between">
                    <h3 class="heading-sm">Lembah Curug &amp; Pendopo</h3>
                    <span class="text-xs text-subtle mono">03</span>
                </div>
                <p class="text-xs text-muted">Ruang terbuka alami dan area kumpul rombongan sekolah, komunitas, maupun keluarga.</p>
            </article>
        </div>
    </div>
</section>
 
{{-- 4. Tiga Pilar Konservasi & Alur Transparan (persis Figma) --}}
<section class="container page-section">
    <div class="pillars-grid-3">
        <div>
            <p class="eyebrow">01 / Konservasi</p>
            <h3 class="heading-md mt-2">Kelestarian Ekologi</h3>
            <p class="text-sm text-muted mt-2">
                Pengelolaan rumpun bambu berkelanjutan, pemeliharaan mata air alami lereng Slamet, serta sistem kuota 10 lahan tenda agar alam tetap lestari.
            </p>
        </div>
        <div>
            <p class="eyebrow">02 / Transparansi</p>
            <h3 class="heading-md mt-2">Reservasi &amp; E-Tiket Digital</h3>
            <p class="text-sm text-muted mt-2">
                Pilih skema DP 50% atau Lunas 100% via QRIS maupun Transfer BRI. Pantau status verifikasi dan simpan e-tiket QR permanen di akun Anda.
            </p>
        </div>
        <div>
            <p class="eyebrow">03 / Keramahan</p>
            <h3 class="heading-md mt-2">Pemandu Lokal Berlisensi</h3>
            <p class="text-sm text-muted mt-2">
                Didampingi tim operasional dan front desk lokal Banyumas yang ramah, siap membantu check-in hingga kegiatan outbound rombongan Anda.
            </p>
        </div>
    </div>
</section>
@endsection
