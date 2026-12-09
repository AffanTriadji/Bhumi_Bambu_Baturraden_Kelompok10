@extends('layouts.public')
 
@section('title', 'Kontak & Lokasi | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<section class="container" style="padding-top: 48px; padding-bottom: 36px; border-bottom: 1px solid var(--border);">
    <div style="max-width: 640px;">
        <h1 class="heading-xl">Lokasi, jam operasional, dan saluran pembayaran resmi</h1>
        <p class="text-base text-muted mt-3">
            Untuk koordinasi rombongan outbound, survei lokasi, atau kendala verifikasi reservasi, silakan hubungi tim pengelola kami setiap hari.
        </p>
    </div>
</section>
 
<section class="container page-section">
    <div class="two-col-main">
        <div class="stack-md">
            <div class="divider-bottom">
                <p class="text-xs text-subtle">Alamat kawasan</p>
                <p class="font-medium mt-1">
                    Jl. Wisata Baturraden KM 12, Desa Karangsalam, Kecamatan Baturraden, Kabupaten Banyumas, Jawa Tengah 53151
                </p>
            </div>
            <div class="divider-bottom">
                <p class="text-xs text-subtle">WhatsApp &amp; email reservasi</p>
                <p class="font-medium tabular mt-1">+62 812-2700-8899</p>
                <p class="text-sm text-muted mt-1">halo@bhumibambu-baturraden.id</p>
            </div>
            <div class="divider-bottom">
                <p class="text-xs text-subtle">Jam operasional</p>
                <p class="text-sm mt-1">Loket tiket reguler: 07.00 – 17.00 WIB</p>
                <p class="text-sm text-muted mt-1">Check-in camping: 14.00 WIB | Check-out: 12.00 WIB</p>
            </div>
            <div>
                <p class="text-xs text-subtle">Akses dari Stasiun Purwokerto</p>
                <p class="text-sm text-muted mt-1">
                    Ambil arah utara menuju Jl. Raya Baturraden sekitar 25 menit. Sebelum gerbang Lokawisata Baturraden, belok kanan mengikuti petunjuk Desa Karangsalam sejauh 1,5 km. Area parkir tersedia untuk bus medium dan kendaraan pribadi.
                </p>
            </div>
        </div>
 
        <div class="card-linen stack-md">
            <div>
                <h2 class="heading-lg">Rekening dan QRIS resmi</h2>
                <p class="text-sm text-muted mt-2">
                    Seluruh pembayaran reservasi daring (baik DP 50% maupun pelunasan 100%) hanya diterima melalui saluran resmi pengelola di bawah ini.
                </p>
            </div>
 
            <div class="form-grid-2">
                <div class="card card-pad">
                    <p class="text-xs text-subtle">Transfer Bank BRI</p>
                    <p class="mono font-semibold mt-2">0077-01-009881-50-4</p>
                    <p class="text-xs text-muted mt-1">a.n. Pengelola Wisata Bhumi Bambu Baturraden</p>
                </div>
                <div class="card card-pad">
                    <p class="text-xs text-subtle">QRIS Nasional (NMID)</p>
                    <p class="mono font-semibold mt-2">ID1026008891234</p>
                    <p class="text-xs text-muted mt-1">Merchant: Wisata Bhumi Bambu Baturraden</p>
                </div>
            </div>
 
            <div class="row-between divider-top">
                <p class="text-xs text-muted">Pelunasan sisa DP 50% dilayani via QRIS, Tunai, atau Transfer di meja Front Desk.</p>
                <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : route('home') }}" class="btn btn-primary">Pesan sekarang</a>
            </div>
        </div>
    </div>
</section>
@endsection
