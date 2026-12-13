@extends('layouts.public')
 
@section('title', 'Reservasi & E-Tiket Saya')
@section('page_title', 'Reservasi saya')
@section('page_subtitle', 'Pantau status verifikasi pembayaran, sisa tagihan DP, dan akses e-tiket permanen')
 
@section('header_actions')
    <a href="{{ route('visitor.reservations.create') }}" class="btn btn-primary btn-sm">+ Pesan paket</a>
@endsection
 
@section('content')
<div class="stack-lg">
    <div class="stat-strip">
        <div class="stat-item">
            <p class="stat-label">Total reservasi</p>
            <p class="stat-value">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Menunggu verifikasi</p>
            <p class="stat-value text-amber">{{ $stats['pending'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Disetujui / aktif</p>
            <p class="stat-value text-green">{{ $stats['approved'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Perlu ajukan ulang</p>
            <p class="stat-value text-red">{{ $stats['rejected'] }}</p>
        </div>
    </div>
 
    <div class="tabs-bar">
        <div class="tabs">
            @php
                $tabs = [
                    'all' => 'Semua',
                    'menunggu_verifikasi' => 'Menunggu verifikasi',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'check_in' => 'Check-in',
                    'check_out' => 'Check-out',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('visitor.reservations.index', ['status' => $key]) }}" class="tab-link {{ $statusFilter === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
 
    @if ($reservations->isEmpty())
        <div class="card card-pad text-center" style="padding: 52px 24px;">
            <h2 class="heading-md">Belum ada reservasi</h2>
            <p class="text-sm text-muted mt-2">Mulai dengan memilih paket Camping Ground atau Outbound &amp; Gathering di katalog wisata.</p>
            <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : route('visitor.reservations.create') }}" class="btn btn-primary mt-6">Lihat katalog paket &rarr;</a>
        </div>
    @else
        <div class="stack-md">
            @foreach ($reservations as $res)
                <div class="card card-pad">
                    <div class="row-between divider-bottom">
                        <div class="row-wrap text-xs">
                            <span class="mono font-semibold">{{ $res->booking_code }}</span>
                            <span class="badge {{ $res->statusBadgeClass() }}">{{ $res->statusLabel() }}</span>
                            @if ($res->ticket_code)
                                <span class="mono text-pine font-semibold">Tiket {{ $res->ticket_code }}</span>
                            @endif
                        </div>
                        <span class="text-xs text-subtle tabular">{{ $res->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
 
                    <div class="res-card-grid">
                        <div>
                            <p class="text-xs text-subtle">{{ $res->package->categoryLabel() }}</p>
                            <h3 class="heading-sm mt-1">{{ $res->package->name }}</h3>
                            <p class="text-xs text-muted tabular mt-1">
                                @if ($res->package->isOutbound())
                                    Kunjungan {{ $res->check_in_date->translatedFormat('d M Y') }} | {{ $res->guest_count }} orang
                                @else
                                    {{ $res->check_in_date->translatedFormat('d M') }} – {{ $res->computedCheckOutDate()->translatedFormat('d M Y') }} ({{ $res->durationLabel() }}) | {{ $res->guest_count }} orang
                                @endif
                                @if ($res->tent)
                                    | <strong class="text-ink">Tenda {{ $res->tent->tent_number }}</strong>
                                @endif
                            </p>
                        </div>
 
                        <div class="mini-stats">
                            <div>
                                <p class="text-subtle">Total ({{ $res->schemeLabel() }})</p>
                                <p class="font-semibold tabular mt-1">{{ \App\Models\Reservation::formatRupiah($res->total_price) }}</p>
                            </div>
                            <div>
                                <p class="text-subtle">Terbayar</p>
                                <p class="font-semibold text-green tabular mt-1">{{ \App\Models\Reservation::formatRupiah($res->amount_paid) }}</p>
                            </div>
                            <div>
                                <p class="text-subtle">Sisa tagihan</p>
                                <p class="font-semibold tabular mt-1 {{ $res->remaining_balance > 0 ? 'text-amber' : 'text-green' }}">
                                    {{ $res->remaining_balance > 0 ? \App\Models\Reservation::formatRupiah($res->remaining_balance) : 'Lunas' }}
                                </p>
                            </div>
                        </div>
 
                        <div class="row-end">
                            @if ($res->ticket_code && in_array($res->status, ['disetujui', 'check_in', 'check_out']))
                                <a href="{{ route('visitor.reservations.eticket', $res) }}" class="btn btn-primary btn-sm">Lihat e-tiket</a>
                            @endif
 
                            @if ($res->status === 'ditolak')
                                <a href="{{ route('visitor.reservations.edit', $res) }}" class="btn btn-danger btn-sm">Ajukan ulang</a>
                            @endif
 
                            <a href="{{ route('visitor.reservations.show', $res) }}" class="btn btn-outline btn-sm">Detail</a>
 
                            @if (in_array($res->status, ['menunggu_verifikasi', 'ditolak']))
                                <form method="POST" action="{{ route('visitor.reservations.destroy', $res) }}"
                                      onsubmit="return confirmFormSubmit(this, 'Batalkan reservasi?', 'Pesanan {{ $res->booking_code }} akan dibatalkan dan dihapus dari daftar.', 'Batalkan pesanan', 'danger')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost-danger btn-sm">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
 
                    @if ($res->status === 'ditolak' && $res->rejection_reason)
                        <div class="alert alert-danger mt-4 text-xs" style="padding: 10px 14px;">
                            <p><strong>Catatan penolakan admin:</strong> {{ $res->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
