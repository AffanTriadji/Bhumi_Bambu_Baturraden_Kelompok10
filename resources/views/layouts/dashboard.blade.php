<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Bhumi Bambu Baturraden</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bhumi-bambu.png') }}">
    @foreach (['base.css', 'komponen-operasional.css', 'publik-reservasi.css', 'dashboard-kasir.css', 'paket.css'] as $cssFile)
        @if (file_exists(public_path('css/' . $cssFile)))
            <link rel="stylesheet" href="{{ asset('css/' . $cssFile) }}">
        @endif
    @endforeach
    @stack('styles')
</head>
<body>
 
    <div class="dashboard-shell">
        <div id="sidebarOverlay" class="sidebar-overlay hidden" onclick="toggleSidebar()"></div>
 
        <aside id="dashboardSidebar" class="sidebar no-print">
            @php
                $safeRoute = fn (string $name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
                $dashRoute = auth()->user()->dashboardRouteName();
            @endphp
            <div class="sidebar-brand">
                <a href="{{ $safeRoute($dashRoute) }}" class="sidebar-brand-link" aria-label="Bhumi Bambu Baturraden">
                    <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" style="height: 40px; width: auto; object-fit: contain;">
                    <div>
                        <p class="sidebar-brand-name">Bhumi Bambu</p>
                        <p class="sidebar-brand-sub">Baturraden</p>
                    </div>
                </a>
                <button type="button" class="sidebar-close" onclick="toggleSidebar()" aria-label="Tutup menu">&times;</button>
            </div>
 
            <div class="sidebar-role">
                {{ auth()->user()->roleLabel() }}
            </div>
 
            <nav class="sidebar-nav">
                <p class="sidebar-section-label">Ruang Kerja</p>
                @php $role = auth()->user()->role; @endphp
 
                @if ($role === 'admin')
                    <a href="{{ $safeRoute('admin.verifications.index') }}" class="nav-item {{ request()->routeIs('admin.verifications.*') ? 'active' : '' }}">
                        <span>Verifikasi Bayar</span>
                        <span class="nav-item-sub">Tinjau bukti transfer</span>
                    </a>
                    <a href="{{ $safeRoute('internal.outbound.index') }}" class="nav-item {{ request()->routeIs('internal.outbound.*') ? 'active' : '' }}">
                        <span>Outbound</span>
                        <span class="nav-item-sub">Reservasi rombongan</span>
                    </a>
                    <a href="{{ $safeRoute('internal.packages.index') }}" class="nav-item {{ request()->routeIs('internal.packages.*') ? 'active' : '' }}">
                        <span>Manajemen Paket</span>
                        <span class="nav-item-sub">Tarif &amp; kuota wisata</span>
                    </a>
                @endif
 
                @if ($role === 'kasir')
                    <a href="{{ $safeRoute('kasir.frontdesk.index') }}" class="nav-item {{ request()->routeIs('kasir.frontdesk.*') ? 'active' : '' }}">
                        <span>Front Desk</span>
                        <span class="nav-item-sub">Check-in &amp; check-out</span>
                    </a>
                    <a href="{{ $safeRoute('internal.outbound.index') }}" class="nav-item {{ request()->routeIs('internal.outbound.*') ? 'active' : '' }}">
                        <span>Outbound</span>
                        <span class="nav-item-sub">Reservasi rombongan</span>
                    </a>
                    <a href="{{ $safeRoute('kasir.walkin.index') }}" class="nav-item {{ request()->routeIs('kasir.walkin.*') ? 'active' : '' }}">
                        <span>Kasir Walk-In</span>
                        <span class="nav-item-sub">Tiket reguler loket</span>
                    </a>
                @endif
 
                @if ($role === 'operasional')
                    <a href="{{ $safeRoute('operasional.tents.index') }}" class="nav-item {{ request()->routeIs('operasional.tents.*') ? 'active' : '' }}">
                        <span>Okupansi Tenda</span>
                        <span class="nav-item-sub">10 unit lahan tenda</span>
                    </a>
                @endif
 
                @if ($role === 'management')
                    <a href="{{ $safeRoute('management.financial.index') }}" class="nav-item {{ request()->routeIs('management.financial.*') ? 'active' : '' }}">
                        <span>Finansial</span>
                        <span class="nav-item-sub">Rekap &amp; export CSV</span>
                    </a>
                    <a href="{{ $safeRoute('internal.packages.index') }}" class="nav-item {{ request()->routeIs('internal.packages.*') ? 'active' : '' }}">
                        <span>Manajemen Paket</span>
                        <span class="nav-item-sub">Tarif &amp; kuota wisata</span>
                    </a>
                @endif
            </nav>
 
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div class="user-meta">
                        <p class="user-name">{{ auth()->user()->name }}</p>
                        <p class="user-email">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </aside>
 
        <div class="dashboard-main">
            <header class="topbar no-print">
                <div class="topbar-left">
                    <button type="button" class="sidebar-open-btn" onclick="toggleSidebar()" aria-label="Buka menu">&#9776;</button>
                    <div>
                        <h1 class="topbar-title">@yield('page_title', 'Dashboard')</h1>
                        <p class="topbar-subtitle">@yield('page_subtitle', 'Wisata Bhumi Bambu Baturraden')</p>
                    </div>
                </div>
                <div class="row-wrap">
                    <span class="shift-pill">{{ now()->translatedFormat('d M Y') }} | Shift Aktif</span>
                    @yield('header_actions')
                </div>
            </header>
 
            <main class="dashboard-content">
                @if (session('success') || session('error') || session('warning'))
                    @php
                        $alertType = session('error') ? 'alert-danger' : (session('warning') ? 'alert-warning' : 'alert-success');
                        $alertMsg = session('success') ?? session('error') ?? session('warning');
                    @endphp
                    <div class="alert {{ $alertType }} mb-6 no-print">
                        <span>{{ $alertMsg }}</span>
                        <button type="button" class="modal-close" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
                    </div>
                @endif
 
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
            </main>
        </div>
    </div>
 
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
 
    <script src="{{ asset('js/bhumi.js') }}"></script>
    @stack('scripts')
</body>
</html>