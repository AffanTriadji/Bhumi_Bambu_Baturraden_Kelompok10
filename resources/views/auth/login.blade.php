@extends('layouts.public')
 
@section('title', 'Masuk Akun | Wisata Bhumi Bambu Baturraden')
@section('hide_header', '1')
@section('hide_footer', '1')
 
@section('content')
<div class="login-split">
    <div class="login-visual">
        <a href="{{ route('home') }}" class="login-visual-inner row" style="gap: 12px;">
            <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" style="height: 46px; width: auto; object-fit: contain;">
            <div>
                <p class="font-bold text-base" style="color: #ffffff; line-height: 1.15;">Bhumi Bambu</p>
                <p class="text-xs" style="letter-spacing: 0.16em; text-transform: uppercase; color: rgba(236, 231, 220, 0.65); margin-top: 2px;">Baturraden</p>
            </div>
        </a>
 
        <div class="login-visual-inner" style="max-width: 440px; margin: 36px 0;">
            <p class="eyebrow" style="color: var(--teak-400);">Portal Pengunjung &amp; Operasional</p>
            <h1 class="heading-hero mt-3" style="color: #ffffff;">
                Keramahan alam, dikelola dengan tenang.
            </h1>
            <p class="text-sm mt-4" style="color: rgba(252, 251, 248, 0.78); line-height: 1.65;">
                Satu portal terpadu untuk pemesanan tiket pengunjung, pemantauan e-tiket, serta operasional harian Wisata Bhumi Bambu Baturraden.
            </p>
        </div>
 
        <div class="login-visual-inner text-xs" style="border-top: 1px solid rgba(255, 255, 255, 0.12); padding-top: 16px; color: rgba(236, 231, 220, 0.65);">
            Desa Karangsalam, Baturraden, Banyumas | Buka setiap hari, 07.00 - 17.00 WIB
        </div>
    </div>
 
    <div class="login-form-pane">
        <div style="max-width: 400px; width: 100%; margin: 0 auto;">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-muted" style="display: inline-block; margin-bottom: 24px; letter-spacing: 0.06em; text-transform: uppercase;">
                &larr; Kembali ke Beranda
            </a>
            <p class="eyebrow eyebrow-pine">Portal Akun</p>
            <h2 class="heading-lg mt-2">Selamat datang kembali</h2>
            <p class="text-sm text-muted mt-1">Masuk menggunakan akun pengunjung atau akun staff operasional Anda.</p>
 
            @if ($errors->any())
                <div class="alert alert-danger mt-4">
                    <div class="stack-xs text-xs">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
 
            <form method="POST" action="{{ route('login.store') }}" class="stack-md mt-6">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email pengguna</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com" class="form-control">
                </div>
 
                <div class="form-group">
                    <label for="password" class="form-label">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="form-control">
                </div>
 
                <label class="row text-xs text-muted" style="cursor: pointer;">
                    <input type="checkbox" name="remember">
                    <span>Tetap masuk pada perangkat ini</span>
                </label>
 
                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk ke Akun &rarr;</button>
            </form>
 
            <p class="divider-top mt-6 text-center text-sm text-muted">
                Belum memiliki akun pengunjung?
                <a href="{{ route('register') }}" class="text-pine font-semibold link-underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
