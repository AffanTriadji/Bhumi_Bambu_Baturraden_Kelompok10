@extends('layouts.dashboard')
 
@section('title', 'Kasir Walk-In')
@section('page_title', 'Kasir walk-in')
@section('page_subtitle', 'Penjualan Tiket Reguler langsung di loket (Rp 15.000 - akses semua wisata) via QRIS atau Tunai')
 
@section('content')
<div class="pos-grid">
    <div class="card card-pad stack-md">
        <div class="row-between divider-bottom">
            <h2 class="heading-sm">Transaksi tiket reguler</h2>
            <span class="text-xs text-muted">QRIS / Tunai</span>
        </div>
 
        <form method="POST" action="{{ route('kasir.walkin.store') }}" id="walkinForm" class="stack-md">
            @csrf
 
            <div class="sub-box row-between">
                <div>
                    <p class="text-sm font-semibold">{{ $ticketType }}</p>
                    <p class="text-xs text-muted mt-1">Akses seluruh wahana &amp; spot wisata Bhumi Bambu</p>
                </div>
                <div class="text-right nowrap">
                    <p class="text-lg font-bold text-pine tabular">Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
                    <p class="text-xs text-subtle">per orang</p>
                </div>
            </div>
 
            <div class="form-group">
                <label for="walkinQty" class="form-label">Jumlah tiket</label>
                <div class="qty-stepper">
                    <button type="button" onclick="adjustQty(-1)" aria-label="Kurangi jumlah" class="qty-btn">&minus;</button>
                    <input type="number" name="quantity" id="walkinQty" value="{{ old('quantity', 1) }}" required min="1" max="200" class="form-control text-center font-bold tabular" style="height: 44px; font-size: 16px;">
                    <button type="button" onclick="adjustQty(1)" aria-label="Tambah jumlah" class="qty-btn">+</button>
                </div>
 
                <div class="preset-grid">
                    @foreach ([1, 2, 3, 4, 5, 10] as $preset)
                        <button type="button" onclick="setQty({{ $preset }})" class="preset-btn tabular">{{ $preset }}</button>
                    @endforeach
                </div>
            </div>
 
            <div class="form-group">
                <label class="form-label">Metode pembayaran</label>
                <div class="choice-grid">
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="qris" checked onchange="updateWalkinTotal()">
                        <div class="choice-box text-center text-xs font-semibold">QRIS</div>
                    </label>
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="cash" onchange="updateWalkinTotal()">
                        <div class="choice-box text-center text-xs font-semibold">Tunai (Cash)</div>
                    </label>
                </div>
            </div>
 
            <div class="card-dark">
                <p id="walkinMethodCaption" class="text-xs" style="color: rgba(236,231,220,0.72);">Total bayar QRIS</p>
                <p id="walkinTotalDisplay" class="text-2xl font-bold tabular mt-1">Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
                <p id="walkinBreakdown" class="text-xs tabular mt-1" style="color: rgba(236,231,220,0.68);">1 tiket × Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
            </div>
 
            <button type="submit" id="walkinSubmitBtn" class="btn btn-primary btn-lg btn-block">
                Catat pembayaran &amp; cetak struk
            </button>
        </form>
    </div>
 
    <div class="stack-md">
        <div class="stat-strip cols-3">
            <div class="stat-item">
                <p class="stat-label">Transaksi</p>
                <p class="stat-value">{{ $todayStats['count'] }}</p>
            </div>
            <div class="stat-item">
                <p class="stat-label">Tiket terjual</p>
                <p class="stat-value">{{ $todayStats['tickets_sold'] }}</p>
            </div>
            <div class="stat-item">
                <p class="stat-label">Omzet loket</p>
                <p class="stat-value text-pine" style="font-size: 20px;">Rp {{ number_format($todayStats['revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
 
        <div class="card">
            <div class="card-header">
                <h3 class="heading-sm">Riwayat transaksi loket</h3>
                <form method="GET" action="{{ route('kasir.walkin.index') }}" class="row">
                    <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm tabular" style="width: 155px;">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                </form>
            </div>
 
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; waktu</th>
                            <th>Jenis tiket</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $tx)
                            <tr>
                                <td>
                                    <p class="mono text-xs font-semibold">{{ $tx->transaction_code }}</p>
                                    <p class="text-xs text-subtle tabular">{{ $tx->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="text-xs">
                                    <p class="font-semibold">{{ $tx->ticket_type }}</p>
                                    <p class="text-subtle">{{ $tx->methodLabel() }}</p>
                                </td>
                                <td class="text-right tabular text-xs font-semibold">{{ $tx->quantity }}</td>
                                <td class="text-right font-semibold tabular nowrap text-xs">
                                    Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-right nowrap">
                                    <div class="row-end">
                                        <a href="{{ route('kasir.walkin.receipt', $tx) }}" class="btn btn-outline btn-sm">Cetak</a>
                                        <form method="POST" action="{{ route('kasir.walkin.destroy', $tx) }}"
                                              onsubmit="return confirmFormSubmit(this, 'Hapus transaksi?', 'Transaksi {{ $tx->transaction_code }} akan dihapus permanen.', 'Hapus', 'danger')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="table-empty">Belum ada transaksi walk-in pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
 
@push('scripts')
<script>
    const UNIT_PRICE = {{ $unitPrice }};
    const qtyInput = document.getElementById('walkinQty');
    const totalDisplay = document.getElementById('walkinTotalDisplay');
    const breakdownEl = document.getElementById('walkinBreakdown');
 
    function updateWalkinTotal() {
        const qty = Math.max(1, parseInt(qtyInput.value || 1, 10));
        const total = qty * UNIT_PRICE;
        const method = document.querySelector('input[name="payment_method"]:checked')?.value || 'qris';
        document.getElementById('walkinMethodCaption').textContent = method === 'cash' ? 'Total bayar Tunai (Cash)' : 'Total bayar QRIS';
        totalDisplay.textContent = formatRupiah(total);
        breakdownEl.textContent = `${qty} tiket × ${formatRupiah(UNIT_PRICE)}`;
    }
 
    function adjustQty(delta) {
        const next = Math.min(200, Math.max(1, (parseInt(qtyInput.value || 1, 10)) + delta));
        qtyInput.value = next;
        updateWalkinTotal();
    }
 
    function setQty(val) {
        qtyInput.value = val;
        updateWalkinTotal();
    }
 
    qtyInput.addEventListener('input', updateWalkinTotal);
    updateWalkinTotal();
 
    const walkinSubmitBtn = document.getElementById('walkinSubmitBtn');
 
    document.getElementById('walkinForm').addEventListener('submit', function () {
        walkinSubmitBtn.disabled = true;
        walkinSubmitBtn.classList.add('is-disabled');
        walkinSubmitBtn.textContent = 'Memproses transaksi...';
    });
 
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
            return;
        }
        walkinSubmitBtn.disabled = false;
        walkinSubmitBtn.classList.remove('is-disabled');
        walkinSubmitBtn.textContent = 'Catat pembayaran & cetak struk';
    });
</script>
@endpush
