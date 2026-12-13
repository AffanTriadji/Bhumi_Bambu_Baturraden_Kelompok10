@extends('layouts.dashboard')
 
@section('title', 'Pesanan Outbound & Gathering')
@section('page_title', 'Pesanan outbound & gathering')
@section('page_subtitle', 'Koordinasi kedatangan rombongan, jumlah peserta, dan status pembayaran DP')
 
@section('content')
<div class="stack-lg">
    <div class="stat-strip cols-3">
        <div class="stat-item">
            <p class="stat-label">Total pesanan rombongan</p>
            <p class="stat-value">{{ $stats['total_groups'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Peserta terkonfirmasi</p>
            <p class="stat-value">{{ $stats['total_participants'] }} orang</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Rombongan belum lunas</p>
            <p class="stat-value text-amber">{{ $stats['unpaid_dp'] }}</p>
        </div>
    </div>
 
    <div class="tabs-bar">
        <div class="tabs">
            @php
                $tabs = [
                    'all' => 'Semua rombongan',
                    'menunggu_verifikasi' => 'Menunggu verifikasi',
                    'disetujui' => 'Disetujui',
                    'check_in' => 'Berlangsung',
                    'check_out' => 'Selesai',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('internal.outbound.index', ['status' => $key]) }}" class="tab-link {{ $status === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
 
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Booking &amp; instansi</th>
                        <th>Paket &amp; catatan</th>
                        <th>Jadwal &amp; peserta</th>
                        <th class="text-right">Pembayaran</th>
                        <th>Status</th>
                        <th class="text-right">Koordinasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $res)
                        <tr>
                            <td>
                                <p class="mono text-xs text-muted">{{ $res->booking_code }}</p>
                                <p class="font-semibold mt-1">{{ $res->customer_name }}</p>
                                <p class="text-xs text-subtle tabular">{{ $res->customer_phone }}</p>
                            </td>
                            <td>
                                <p class="font-semibold text-sm">{{ $res->package->name }}</p>
                                @if ($res->notes)
                                    <p class="text-xs text-muted mt-1" style="max-width: 280px;">{{ $res->notes }}</p>
                                @endif
                            </td>
                            <td class="text-xs nowrap">
                                <p class="font-semibold">{{ $res->check_in_date->translatedFormat('d M Y') }}</p>
                                <p class="text-muted tabular mt-1">{{ $res->guest_count }} peserta</p>
                            </td>
                            <td class="text-right nowrap">
                                <p class="font-semibold tabular">{{ \App\Models\Reservation::formatRupiah($res->total_price) }}</p>
                                @if ($res->isPaidOff())
                                    <p class="text-xs text-green font-semibold mt-1">Lunas 100%</p>
                                @else
                                    <p class="text-xs text-amber font-semibold tabular mt-1">Sisa {{ \App\Models\Reservation::formatRupiah($res->remaining_balance) }}</p>
                                @endif
                            </td>
                            <td class="nowrap">
                                <span class="badge {{ $res->statusBadgeClass() }}">{{ $res->statusLabel() }}</span>
                            </td>
                            <td class="text-right nowrap">
                                @if (auth()->user()->role === 'admin' && $res->status === 'menunggu_verifikasi')
                                    <a href="{{ route('admin.verifications.index', ['q' => $res->booking_code]) }}" class="btn btn-primary btn-sm">Verifikasi</a>
                                @elseif (auth()->user()->role === 'kasir' && in_array($res->status, ['disetujui', 'check_in']))
                                    <a href="{{ route('kasir.frontdesk.index', ['q' => $res->booking_code]) }}" class="btn btn-primary btn-sm">Front desk</a>
                                @else
                                    <span class="text-xs text-subtle">Terpantau</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada pesanan outbound pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
