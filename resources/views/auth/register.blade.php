@extends('layouts.public')
 
@section('title', 'Daftar Akun Pengunjung | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<div class="container">
    <div class="auth-box">
        <h1 class="heading-lg">Daftar akun pengunjung</h1>
        <p class="text-sm text-muted mt-2">
            Buat akun untuk mengajukan pemesanan paket wisata dan menyimpan e-tiket secara permanen.
        </p>
 
        @if ($errors->any())
            <div class="alert alert-danger mt-4">
                <div class="stack-xs text-xs">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif
 
        <form method="POST" action="{{ route('register.store') }}" class="stack-md mt-6">
            @csrf
            <div class="form-group">
                <label class="form-label" for="registerName">Nama lengkap</label>
                <input id="registerName" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Contoh: Raka Pratama" class="form-control">
            </div>
 
            <div class="form-group">
                <label class="form-label" for="registerEmail">Alamat email</label>
                <input id="registerEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="form-control">
            </div>
 
            <div class="form-group">
                <label class="form-label" for="registerPhone">Nomor WhatsApp aktif</label>
                <input id="registerPhone" type="text" name="phone_number" value="{{ old('phone_number') }}" required autocomplete="tel" placeholder="081234567890" class="form-control tabular">
            </div>
 
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="registerPassword">Kata sandi</label>
                    <input id="registerPassword" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 6 karakter" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="registerPasswordConfirm">Konfirmasi sandi</label>
                    <input id="registerPasswordConfirm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" class="form-control">
                </div>
            </div>
 
            <button type="submit" class="btn btn-primary btn-lg btn-block mt-2">Buat akun</button>
        </form>
 
        <p class="divider-top mt-6 text-center text-sm text-muted">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="text-pine font-semibold link-underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
