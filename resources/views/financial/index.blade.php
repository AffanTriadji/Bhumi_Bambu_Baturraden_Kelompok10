@extends('layouts.dashboard')

@section('title', 'Laporan Finansial')
@section('page_title', 'Laporan finansial')
@section('page_subtitle', 'Rekap pendapatan harian dari reservasi online dan penjualan tiket reguler walk-in')

@section('header_actions')
  <a href="{{ route('management.financial.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-primary btn-sm">
    Export Excel (.csv)
  </a>
@endsection

@section('content')
<div class="stack-lg">
   <form method="GET" action="{{ route('management.financial.index') }}" class="card card-pad row-wrap" style="align-items: flex-end;">
     <div class="form-group">
       <label class="form-label">Tanggal mulai</label>
       <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm tabular" style="width: 170px;">
     </div>
     <div class="form-group">
       <label class="form-label">Tanggal akhir</label>
       <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm tabular" style="width: 170px;">
     </div>
     <button type="submit" class="btn btn-primary btn-sm">Terapkan filter</button>
     <a href="{{ route('management.financial.index', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline btn-sm">
       Hari ini
     </a>
  </form>

  @php
    $totalRev = max(1, $summary['total_revenue']);
    $onlinePct = round(($summary['online_revenue'] / $totalRev) * 100);
    $walkinPct = 100 - $onlinePct;
  @endphp

  <div class="revenue-grid">
    <div class="card-dark stack-md" style="justify-content: space-between;">
      <div>
         <p class="text-xs" style="color: rgba(236,231,220,0.72);">Total pendapatan periode</p>
         <p class="text-2xl font-bold tabular mt-2">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
         <p class="text-xs tabular mt-2" style="color: rgba(236,231,220,0.68);">
           {{ $summary['total_transactions'] }} transaksi terverifikasi ({{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }})
         </p>
      </div>

      <div style="border-top: 1px solid rgba(255,255,255,0.12); padding-top: 14px;">
         <div class="row-between text-xs tabular mb-2" style="color: rgba(236,231,220,0.78);">
           <span>Reservasi online ({{ $onlinePct }}%)</span>
           <span>Walk-in ({{ $walkinPct }}%)</span>
         </div>
         <div class="progress-track">
           <div class="progress-online" style="width: {{ $onlinePct }}%;"></div>
           <div class="progress-walkin" style="width: {{ $walkinPct }}%;"></div>
         </div>
      </div>
    </div>

    <div class="two-col-equal">
        <div class="card card-pad stack-md" style="justify-content: space-between;">
          <div>
             <p class="text-xs text-muted">Pendapatan reservasi online</p>
             <p class="text-xl font-bold tabular mt-2">Rp {{ number_format($summary['online_revenue'], 0, ',', '.') }}</p>
          </div>
          <p class="text-xs text-subtle tabular">{{ $summary['online_count'] }} pembayaran terverifikasi (DP &amp; pelunasan)</p>
        </div>

        <div class="card card-pad stack-md" style="justify-content: space-between;">
          <div>
             <p class="text-xs text-muted">Pendapatan tiket walk-in</p>
             <p class="text-xl font-bold tabular mt-2">Rp {{ number_format($summary['walkin_revenue'], 0, ',', '.') }}</p>
          </div>
          <p class="text-xs text-subtle tabular">{{ $summary['walkin_count'] }} transaksi loket | {{ $summary['walkin_tickets'] }} lembar tiket</p>
        </div>
    </div>
  </div>

  <div class="stat-strip cols-3">
       <div class="stat-item">
         <p class="stat-label">Total via QRIS</p>
         <p class="stat-value" style="font-size: 20px;">Rp {{ number_format($summary['by_method']['qris'], 0, ',', '.') }}</p>
       </div>

       <div class="stat-item">
         <p class="stat-label">Total via Tunai (Cash)</p>
         <p class="stat-value" style="font-size: 20px;">Rp {{ number_format($summary['by_method']['cash'], 0, ',', '.') }}</p>
       </div>

       <div class="stat-item">
         <p class="stat-label">Total via Transfer Bank</p>
         <p class="stat-value" style="font-size: 20px;">Rp {{ number_format($summary['by_method']['transfer_manual'], 0, ',', '.') }}</p>
       </div>
  </div>

  <div class="card">
    <div class="card-header">
       <h2 class="heading-sm">Ringkasan harian</h2>
       <span class="text-xs text-subtle tabular">{{ count($dailyBreakdown) }} hari tercatat</span>
    </div>

    <div class="table-wrap">
       <table class="data-table">
          <thead>
             <tr>
                <th>Tanggal</th>
                <th class="text-right">Reservasi online</th>
                <th class="text-right">Tiket walk-in</th>
                <th class="text-right">Total harian</th>
             </tr>
          </thead>

          <tbody>
             @forelse ($dailyBreakdown as $day)
                <tr>
                   <td class="font-semibold">{{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l, d M Y') }}</td>

                   <td class="text-right tabular">
                      Rp {{ number_format($day['online_total'], 0, ',', '.') }}
                      <span class="text-xs text-subtle">({{ $day['online_count'] }})</span>
                   </td>

                   <td class="text-right tabular">
                      Rp {{ number_format($day['walkin_total'], 0, ',', '.') }}
                      <span class="text-xs text-subtle">({{ $day['walkin_count'] }})</span>
                   </td>

                   <td class="text-right font-bold tabular">
                      Rp {{ number_format($day['grand_total'], 0, ',', '.') }}
                   </td>
                </tr>
             @empty
                <tr>
                   <td colspan="4" class="table-empty">Belum ada transaksi pada rentang tanggal ini.</td>
                </tr>
             @endforelse
          </tbody>
       </table>
    </div>
  </div>

  <div class="two-col-equal">
    <div class="card">
      <div class="card-header">
         <h3 class="heading-sm">Pembayaran reservasi online ({{ $verifiedPayments->count() }})</h3>
      </div>

      <div class="table-wrap table-scroll">
         <table class="data-table">
            <thead>
               <tr>
                  <th>Booking &amp; tamu</th>
                  <th>Jenis</th>
                  <th class="text-right">Nominal</th>
               </tr>
            </thead>

            <tbody>
               @forelse ($verifiedPayments as $pay)
                  <tr>
                     <td class="text-xs">
                        <p class="mono font-semibold">{{ $pay->reservation?->booking_code }}</p>
                        <p class="mt-1">{{ $pay->reservation?->customer_name }}</p>
                        <p class="text-subtle tabular">{{ optional($pay->paid_at)->translatedFormat('d M Y, H:i') }}</p>
                     </td>

                     <td class="text-xs">
                        <p class="font-semibold">{{ $pay->typeLabel() }}</p>
                        <p class="text-subtle">{{ $pay->methodLabel() }}</p>
                     </td>

                     <td class="text-right font-semibold tabular nowrap text-xs">
                        Rp {{ number_format($pay->amount, 0, ',', '.') }}
                     </td>
                  </tr>
               @empty
                  <tr><td colspan="3" class="table-empty">Tidak ada data.</td></tr>
               @endforelse
            </tbody>
         </table>
      </div>
    </div>

    <div class="card">
       <div class="card-header">
          <h3 class="heading-sm">Transaksi tiket walk-in ({{ $walkinTransactions->count() }})</h3>
       </div>

       <div class="table-wrap table-scroll">
          <table class="data-table">
             <thead>
                <tr>
                   <th>Kode &amp; tiket</th>
                   <th class="text-right">Qty</th>
                   <th class="text-right">Total</th>
                </tr>
             </thead>

             <tbody>
                @forelse ($walkinTransactions as $tx)
                   <tr>
                      <td class="text-xs">
                         <p class="mono font-semibold">{{ $tx->transaction_code }}</p>
                         <p class="mt-1">{{ $tx->ticket_type }}</p>
                         <p class="text-subtle tabular">{{ $tx->created_at->translatedFormat('d M Y, H:i') }} | {{ $tx->methodLabel() }} | {{ $tx->cashier?->name }}</p>
                      </td>

                      <td class="text-right tabular text-xs font-semibold">{{ $tx->quantity }}</td>

                      <td class="text-right font-semibold tabular nowrap text-xs">
                         Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                      </td>
                   </tr>
                @empty
                   <tr><td colspan="3" class="table-empty">Tidak ada data.</td></tr>
                @endforelse
             </tbody>
          </table>
       </div>
    </div>
  </div>
</div>
@endsection
