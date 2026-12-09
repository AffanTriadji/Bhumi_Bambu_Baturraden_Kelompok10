@extends('layouts.dashboard')
 
@section('title', 'Front Desk Kasir')
@section('page_title', 'Front desk')
@section('page_subtitle', 'Pelunasan sisa DP 50% (QRIS / Cash / Transfer), penempatan tenda saat check-in, dan check-out tamu')
 
@section('content')
<div class="stack-lg">
    <div class="stat-strip">
        <div class="stat-item">
            <p class="stat-label">Siap check-in</p>
            <p class="stat-value text-green">{{ $summary['ready_checkin'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Sedang menginap</p>
            <p class="stat-value">{{ $summary['checked_in'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Ada sisa tagihan DP</p>
            <p class="stat-value text-amber">{{ $summary['unpaid_balance'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Tenda kosong siap pakai</p>
            <p class="stat-value text-pine">{{ $summary['empty_tents'] }}</p>
        </div>
    </div>
 
    <div class="tabs-bar">
        <div class="tabs">
            @php
                $tabs = [
                    'active' => 'Aktif',
                    'disetujui' => 'Menunggu check-in',
                    'check_in' => 'Sedang check-in',
                    'check_out' => 'Selesai check-out',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('kasir.frontdesk.index', ['status' => $key, 'q' => $search]) }}" class="tab-link {{ $status === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
 
        <form method="GET" action="{{ route('kasir.frontdesk.index') }}" class="row">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Kode tiket, booking, atau nama" class="form-control form-control-sm" style="width: 240px;">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>
 
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tiket &amp; tamu</th>
                        <th>Paket &amp; tanggal</th>
                        <th>Tenda</th>
                        <th class="text-right">Pembayaran</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $res)
                        <tr>
                            <td>
                                <p class="mono text-xs font-semibold text-pine">{{ $res->ticket_code }}</p>
                                <p class="font-semibold mt-1">{{ $res->customer_name }}</p>
                                <p class="text-xs text-subtle tabular">{{ $res->booking_code }} | {{ $res->customer_phone }}</p>
                            </td>
                            <td>
                                <p class="font-semibold text-sm">{{ $res->package->name }}</p>
                                <p class="text-xs text-muted tabular mt-1">
                                    @if ($res->package->isOutbound())
                                        {{ $res->check_in_date->translatedFormat('d M Y') }} | {{ $res->guest_count }} orang
                                    @else
                                        {{ $res->check_in_date->translatedFormat('d M') }} – {{ $res->computedCheckOutDate()->translatedFormat('d M Y') }} ({{ $res->durationLabel() }}) | {{ $res->guest_count }} orang
                                    @endif
                                </p>
                            </td>
                            <td class="text-xs">
                                @if ($res->package->isOutbound())
                                    <span class="text-muted">Tanpa tenda (rombongan)</span>
                                @elseif ($res->tent)
                                    <span class="badge badge-neutral mono">{{ $res->tent->tent_number }}</span>
                                @else
                                    <span class="text-subtle">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="text-right nowrap">
                                @if ($res->isPaidOff())
                                    <p class="text-xs font-semibold text-green">Lunas 100%</p>
                                    <p class="text-xs text-subtle tabular mt-1">{{ \App\Models\Reservation::formatRupiah($res->total_price) }}</p>
                                @else
                                    <p class="text-xs font-semibold text-amber tabular">Sisa {{ \App\Models\Reservation::formatRupiah($res->remaining_balance) }}</p>
                                    <p class="text-xs text-subtle tabular mt-1">DP masuk {{ \App\Models\Reservation::formatRupiah($res->amount_paid) }}</p>
                                @endif
                            </td>
                            <td class="nowrap">
                                <span class="badge {{ $res->statusBadgeClass() }}">{{ $res->statusLabel() }}</span>
                            </td>
                            <td class="text-right nowrap">
                                <div class="row-end">
                                    @if ($res->remaining_balance > 0 && in_array($res->status, ['disetujui', 'check_in']))
                                        <button type="button"
                                                onclick="openSettleModal('{{ route('kasir.frontdesk.settle', $res) }}', '{{ addslashes($res->customer_name) }} | {{ $res->booking_code }}', '{{ \App\Models\Reservation::formatRupiah($res->remaining_balance) }}')"
                                                class="btn btn-teak btn-sm">
                                            Lunasi tagihan
                                        </button>
                                    @endif
 
                                    @if ($res->status === 'disetujui' && $res->isPaidOff())
                                        <button type="button"
                                                onclick="openCheckInModal('{{ route('kasir.frontdesk.checkin', $res) }}', '{{ addslashes($res->customer_name) }} | {{ $res->booking_code }}', {{ $res->package->isOutbound() ? 'true' : 'false' }})"
                                                class="btn btn-primary btn-sm">
                                            Check-in
                                        </button>
                                    @endif
 
                                    @if ($res->status === 'check_in' && $res->isPaidOff())
                                        <form method="POST" action="{{ route('kasir.frontdesk.checkout', $res) }}"
                                              onsubmit="return confirmFormSubmit(this, 'Proses check-out?', 'Status tamu {{ addslashes($res->customer_name) }} akan berubah menjadi Check-out dan lahan tenda kembali kosong.', 'Konfirmasi check-out', 'primary')">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">Check-out</button>
                                        </form>
                                    @endif
 
                                    @if ($res->status === 'check_out')
                                        <span class="text-xs text-subtle">Selesai</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada daftar tamu pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
 
<div id="settleModal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3 class="heading-md">Pelunasan sisa tagihan</h3>
                <p id="settleGuestLabel" class="text-xs text-muted mt-1"></p>
            </div>
            <button type="button" class="modal-close" onclick="closeSettleModal()" aria-label="Tutup">&times;</button>
        </div>
 
        <form id="settleForm" method="POST" action="" class="stack-md mt-4">
            @csrf
            <div class="sub-box row-between">
                <span class="text-xs text-muted">Sisa tagihan dibayar</span>
                <span id="settleAmountLabel" class="text-lg font-bold tabular">Rp 0</span>
            </div>
 
            <div class="form-group">
                <label class="form-label">Pilih metode pembayaran</label>
                <div class="stack-xs">
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="qris" checked>
                        <div class="choice-box">
                            <p class="text-sm font-semibold">QRIS</p>
                            <p class="text-xs text-muted">Scan QRIS loket Wisata Bhumi Bambu</p>
                        </div>
                    </label>
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="cash">
                        <div class="choice-box">
                            <p class="text-sm font-semibold">Tunai (Cash)</p>
                            <p class="text-xs text-muted">Pembayaran uang tunai langsung di meja front desk</p>
                        </div>
                    </label>
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="transfer_manual">
                        <div class="choice-box">
                            <p class="text-sm font-semibold">Transfer Bank</p>
                            <p class="text-xs text-muted">Transfer langsung ke rekening resmi BRI Bhumi Bambu</p>
                        </div>
                    </label>
                </div>
            </div>
 
            <div class="row-end">
                <button type="button" onclick="closeSettleModal()" class="btn btn-outline btn-sm">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Konfirmasi lunas</button>
            </div>
        </form>
    </div>
</div>
 
<div id="checkInModal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3 class="heading-md">Proses check-in tamu</h3>
                <p id="checkInGuestLabel" class="text-xs text-muted mt-1"></p>
            </div>
            <button type="button" class="modal-close" onclick="closeCheckInModal()" aria-label="Tutup">&times;</button>
        </div>
        <form id="checkInForm" method="POST" action="" class="stack-md mt-4">
            @csrf
            <div id="tentFieldWrapper" class="form-group">
                <label class="form-label">Pilih nomor lahan tenda kosong</label>
                <select name="tent_id" id="checkInTentSelect" class="form-control">
                    <option value="">Pilih lahan tenda tersedia</option>
                    @foreach ($availableTents as $tent)
                        <option value="{{ $tent->id }}">{{ $tent->tent_number }} - {{ $tent->name }} ({{ $tent->capacity }} org)</option>
                    @endforeach
                </select>
                @if ($availableTents->isEmpty())
                    <p class="text-xs text-red mt-1">Belum ada lahan tenda kosong. Koordinasikan dengan petugas operasional.</p>
                @endif
            </div>
            <div id="outboundNotice" class="sub-box text-xs text-body hidden">
                Paket <strong>Outbound &amp; Gathering</strong> adalah kunjungan wisata reguler rombongan (harian) sehingga <strong>tidak memerlukan lahan tenda</strong>. Langsung konfirmasi kedatangan rombongan.
            </div>
            <div class="row-end">
                <button type="button" onclick="closeCheckInModal()" class="btn btn-outline btn-sm">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Konfirmasi check-in</button>
            </div>
        </form>
    </div>
</div>
@endsection
 
@push('scripts')
<script>
    function openSettleModal(actionUrl, guestLabel, amountLabel) {
        document.getElementById('settleForm').action = actionUrl;
        document.getElementById('settleGuestLabel').textContent = guestLabel;
        document.getElementById('settleAmountLabel').textContent = amountLabel;
        const firstRadio = document.querySelector('#settleForm input[name="payment_method"][value="qris"]');
        if (firstRadio) firstRadio.checked = true;
        document.getElementById('settleModal').classList.add('is-open');
    }
 
    function closeSettleModal() {
        document.getElementById('settleModal').classList.remove('is-open');
    }
 
    function openCheckInModal(actionUrl, guestLabel, isOutbound) {
        document.getElementById('checkInForm').action = actionUrl;
        document.getElementById('checkInGuestLabel').textContent = guestLabel;
        const tentWrapper = document.getElementById('tentFieldWrapper');
        const tentSelect = document.getElementById('checkInTentSelect');
        const outboundNotice = document.getElementById('outboundNotice');
        if (isOutbound) {
            tentWrapper.classList.add('hidden');
            tentSelect.required = false;
            tentSelect.value = '';
            outboundNotice.classList.remove('hidden');
        } else {
            tentWrapper.classList.remove('hidden');
            tentSelect.required = true;
            outboundNotice.classList.add('hidden');
        }
        document.getElementById('checkInModal').classList.add('is-open');
    }
 
    function closeCheckInModal() {
        document.getElementById('checkInModal').classList.remove('is-open');
    }
</script>
@endpush
