<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Wisata Bhumi Bambu Baturraden')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bhumi-bambu.png') }}">
    @foreach (['base.css', 'komponen-operasional.css', 'publik-reservasi.css', 'dashboard-kasir.css', 'paket.css'] as $cssFile)
        @if (file_exists(public_path('css/' . $cssFile)))
            <link rel="stylesheet" href="{{ asset('css/' . $cssFile) }}">
        @endif
    @endforeach
    @stack('styles')
</head>
<body class="public-body">
 
    @unless (View::hasSection('hide_header'))
    <header id="siteHeader" class="site-header no-print">
        <div class="container">
            <div class="header-inner">
                <a href="{{ route('home') }}" class="brand-lockup" aria-label="Bhumi Bambu Baturraden">
                    <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" class="brand-logo">
                    <div>
                        <p class="brand-title">Bhumi Bambu</p>
                        <p class="brand-sub">Baturraden Retreat</p>
                    </div>
                </a>
 
                <nav class="nav-links">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : '#' }}" class="{{ request()->routeIs('packages.catalog', 'packages.show') ? 'active' : '' }}">Paket</a>
                    <a href="{{ route('spots') }}" class="{{ request()->routeIs('spots') ? 'active' : '' }}">Spot Alami</a>
                    <a href="{{ route('story') }}" class="{{ request()->routeIs('story') ? 'active' : '' }}">Cerita</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('reservations.check') ? route('reservations.check') : '#' }}" class="{{ request()->routeIs('reservations.check') ? 'active' : '' }}">Cek Reservasi</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
                </nav>
 
                <div class="nav-actions">
                    @auth
                        @php $dashRoute = auth()->user()->dashboardRouteName(); @endphp
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-text-btn">Keluar</button>
                        </form>
                        <a href="{{ \Illuminate\Support\Facades\Route::has($dashRoute) ? route($dashRoute) : route('home') }}" class="btn btn-primary nav-cta-pill">
                            {{ auth()->user()->role === 'visitor' ? 'Reservasi Saya' : 'Dashboard' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-text-btn">Masuk</a>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : '#' }}" class="btn btn-outline nav-cta-pill">Reservasi</a>
                    @endauth
                </div>
 
                <button type="button" id="mobileMenuBtn" class="mobile-toggle" aria-label="Buka menu">&#9776;</button>
            </div>
        </div>
 
        <div id="mobileMenu" class="mobile-menu hidden">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : '#' }}" class="{{ request()->routeIs('packages.catalog', 'packages.show') ? 'active' : '' }}">Paket Wisata</a>
            <a href="{{ route('spots') }}" class="{{ request()->routeIs('spots') ? 'active' : '' }}">Spot Alami</a>
            <a href="{{ route('story') }}" class="{{ request()->routeIs('story') ? 'active' : '' }}">Cerita Kami</a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('reservations.check') ? route('reservations.check') : '#' }}" class="{{ request()->routeIs('reservations.check') ? 'active' : '' }}">Cek Reservasi</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
            <div class="stack-sm divider-top mt-3">
                @auth
                    <a href="{{ \Illuminate\Support\Facades\Route::has($dashRoute) ? route($dashRoute) : route('home') }}" class="btn btn-primary btn-block">
                        {{ auth()->user()->role === 'visitor' ? 'Reservasi & E-Tiket Saya' : 'Buka Dashboard' }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-block">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-block">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </header>
    @endunless
 
    @if (session('success') || session('error') || session('warning'))
        <div id="flashToast" class="toast no-print">
            <span>{{ session('success') ?? session('error') ?? session('warning') }}</span>
            <button type="button" class="toast-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif
 
    <main class="public-main">
        @hasSection('page_title')
            <section class="container visitor-shell">
                <div class="visitor-header no-print">
                    <div>
                        @auth
                            <p class="text-xs text-muted mb-2">Akun pengunjung | <strong class="text-body">{{ auth()->user()->name }}</strong></p>
                        @endauth
                        <h1 class="heading-xl">@yield('page_title')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-sm text-muted mt-1">@yield('page_subtitle')</p>
                        @endif
                    </div>
                    <div class="row-wrap">
                        @yield('header_actions')
                    </div>
                </div>
 
                @if ($errors->any())
                    <div class="alert alert-danger mb-6 no-print">
                        <div>
                            <p class="font-semibold text-sm">Periksa kembali data yang diisi</p>
                            <ul class="alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
 
                @yield('content')
            </section>
        @else
            @yield('content')
        @endif
    </main>
 
    @unless (View::hasSection('hide_footer'))
    <footer class="site-footer no-print">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="brand-lockup" aria-label="Bhumi Bambu Baturraden">
                        <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" style="height: 44px; width: auto;">
                        <div>
                            <p class="brand-title">Bhumi Bambu</p>
                            <p class="brand-sub">Baturraden Retreat</p>
                        </div>
                    </a>
                    <p class="text-sm mt-4" style="max-width: 340px;">
                        Suaka ekowisata bambu di lereng Gunung Slamet. Menghadirkan ketenangan alami, camping ground eksklusif, dan ruang outbound dalam harmoni alam.
                    </p>
                </div>
 
                <div>
                    <p class="footer-title">Navigasi</p>
                    <ul class="footer-links">
                        <li><a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : '#' }}">Paket Wisata</a></li>
                        <li><a href="{{ route('spots') }}">Spot Alami &amp; Curug</a></li>
                        <li><a href="{{ route('story') }}">Cerita &amp; Konservasi</a></li>
                        <li><a href="{{ \Illuminate\Support\Facades\Route::has('reservations.check') ? route('reservations.check') : '#' }}">Cek Reservasi</a></li>
                    </ul>
                </div>
 
                <div>
                    <p class="footer-title">Lokasi &amp; Kontak</p>
                    <ul class="footer-links">
                        <li>Desa Karangsalam, Baturraden, Banyumas, Jawa Tengah</li>
                        <li>Buka setiap hari, 07.00 - 17.00 WIB</li>
                        <li class="tabular">+62 812-2700-8899</li>
                    </ul>
                </div>
            </div>
 
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Wisata Bhumi Bambu Baturraden. Seluruh hak cipta dilindungi.</p>
                <a href="{{ route('login') }}" class="font-semibold text-pine">Portal pengunjung &amp; staff</a>
            </div>
        </div>
    </footer>
    @endunless
 
    @auth
        <div id="proofPreviewModal" class="modal-backdrop no-print" onclick="closeProofModal()">
            <div class="modal-box modal-box-lg" onclick="event.stopPropagation()">
                <div class="card-header">
                    <div>
                        <h3 id="proofModalTitle" class="heading-sm">Bukti pembayaran</h3>
                        <p id="proofModalSubtitle" class="text-xs text-muted mt-1"></p>
                    </div>
                    <button type="button" class="modal-close" onclick="closeProofModal()" aria-label="Tutup">&times;</button>
                </div>
                <div class="proof-preview-stage">
                    <img id="proofModalImg" src="" alt="Bukti pembayaran">
                </div>
                <div class="card-header" style="border-bottom: none; border-top: 1px solid var(--border);">
                    <a id="proofModalLink" href="#" target="_blank" class="text-xs font-semibold text-pine">Buka gambar penuh &nearr;</a>
                    <button type="button" class="btn btn-outline btn-sm" onclick="closeProofModal()">Tutup</button>
                </div>
            </div>
        </div>
 
        <div id="confirmModal" class="modal-backdrop no-print">
            <div class="modal-box">
                <h3 id="confirmModalTitle" class="heading-md">Konfirmasi tindakan</h3>
                <p id="confirmModalMessage" class="text-sm text-muted mt-2"></p>
                <div class="row-end mt-6">
                    <button type="button" class="btn btn-outline" onclick="closeConfirmModal()">Batal</button>
                    <button type="button" id="confirmModalYes" class="btn btn-primary">Lanjutkan</button>
                </div>
            </div>
        </div>
    @endauth
 
    <script src="{{ asset('js/bhumi.js') }}"></script>
    @stack('scripts')
</body>
</html>
