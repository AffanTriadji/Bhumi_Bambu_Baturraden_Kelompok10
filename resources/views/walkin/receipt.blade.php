@extends('layouts.dashboard')
 
@section('title', 'Struk Tiket ' . $walkin->transaction_code)
@section('page_title', 'Struk tiket walk-in')
@section('page_subtitle', 'Siap cetak untuk pengunjung loket reguler')
 
@section('header_actions')
    <div class="row-wrap">
        <a href="{{ route('kasir.walkin.index') }}" class="btn btn-outline btn-sm">Transaksi baru</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak struk</button>
    </div>
@endsection
 
@section('content')
<div class="receipt-box">
    <div class="text-center receipt-section" style="padding-top: 0;">
        <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" style="height: 48px; width: auto; margin: 0 auto 8px;">
        <p class="text-xs text-muted">Desa Karangsalam, Baturraden, Banyumas</p>
        <p class="text-xs font-semibold text-pine mt-2">Tiket masuk reguler (Walk-in)</p>
    </div>
 
    <div class="receipt-section stack-xs text-xs">
        <div class="summary-row text-xs">
            <span class="text-muted">Nomor struk</span>
            <span class="mono font-semibold">{{ $walkin->transaction_code }}</span>
        </div>
        <div class="summary-row text-xs">
            <span class="text-muted">Waktu</span>
            <span class="tabular">{{ $walkin->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
        </div>
        <div class="summary-row text-xs">
            <span class="text-muted">Kasir</span>
            <span>{{ $walkin->cashier?->name ?? 'Kasir loket' }}</span>
        </div>
    </div>
 
    <div class="receipt-section stack-xs text-xs">
        <p class="font-semibold text-sm">{{ $walkin->ticket_type }}</p>
        <div class="summary-row text-xs text-muted tabular">
            <span>{{ $walkin->quantity }} tiket × Rp {{ number_format($walkin->unit_price, 0, ',', '.') }}</span>
            <span class="font-semibold text-ink">Rp {{ number_format($walkin->total_amount, 0, ',', '.') }}</span>
        </div>
    </div>
 
    <div class="stack-xs mt-4">
        <div class="summary-row font-bold text-base tabular">
            <span>Total bayar</span>
            <span>Rp {{ number_format($walkin->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row text-xs text-green font-semibold">
            <span>Pembayaran</span>
            <span>{{ $walkin->methodLabel() }} | Lunas</span>
        </div>
    </div>
 
    <p class="text-center text-xs text-subtle mt-6">
        Terima kasih telah berkunjung ke Wisata Bhumi Bambu Baturraden.
    </p>
</div>
@endsection
