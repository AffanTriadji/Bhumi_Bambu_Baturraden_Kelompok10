<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\WalkinTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportController extends Controller
{
    /**
     * Laporan Finansial Harian & Rentang Tanggal (Management)
     */
    public function index(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $report = $this->buildReportData($startDate, $endDate);

        return view('financial.index', [
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'summary' => $report['summary'],
            'dailyBreakdown' => $report['daily'],
            'verifiedPayments' => $report['payments'],
            'walkinTransactions' => $report['walkins'],
        ]);
    }

    /**
     * Export Laporan Finansial ke File CSV
     */
    public function export(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);
        $report = $this->buildReportData($startDate, $endDate);

        $filename = 'Laporan_Finansial_Bhumi_Bambu_'
            . $startDate->format('Ymd') . '_'
            . $endDate->format('Ymd') . '.csv';

        return response()->streamDownload(function () use (
            $report,
            $startDate,
            $endDate
        ) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'LAPORAN FINANSIAL WISATA BHUMI BAMBU BATURRADEN'
            ]);

            fputcsv($handle, [
                'Periode',
                $startDate->format('Y-m-d') . ' s/d ' . $endDate->format('Y-m-d')
            ]);

            fputcsv($handle, []);

            // Bagian 1: Rekap Harian
            fputcsv($handle, ['REKAP PENDAPATAN HARIAN']);

            fputcsv($handle, [
                'Tanggal',
                'Jml Trx Online',
                'Pendapatan Reservasi (Rp)',
                'Jml Trx Walk-In',
                'Pendapatan Walk-In (Rp)',
                'Total Pendapatan (Rp)'
            ]);

            foreach ($report['daily'] as $day) {
                fputcsv($handle, [
                    $day['date'],
                    $day['online_count'],
                    $day['online_total'],
                    $day['walkin_count'],
                    $day['walkin_total'],
                    $day['grand_total'],
                ]);
            }

            fputcsv($handle, [
                'TOTAL PERIODE',
                $report['summary']['online_count'],
                $report['summary']['online_revenue'],
                $report['summary']['walkin_count'],
                $report['summary']['walkin_revenue'],
                $report['summary']['total_revenue'],
            ]);

            fputcsv($handle, []);

            // Rekonsiliasi metode pembayaran
            fputcsv($handle, ['REKONSILIASI METODE PEMBAYARAN']);
            fputcsv($handle, ['Metode', 'Total Nominal (Rp)']);

            fputcsv($handle, [
                'QRIS',
                $report['summary']['by_method']['qris']
            ]);

            fputcsv($handle, [
                'Tunai (Cash)',
                $report['summary']['by_method']['cash']
            ]);

            fputcsv($handle, [
                'Transfer Bank',
                $report['summary']['by_method']['transfer_manual']
            ]);

            fputcsv($handle, []);

            // Bagian 2: Pembayaran Reservasi Online
            fputcsv($handle, [
                'RINCIAN PEMBAYARAN RESERVASI ONLINE'
            ]);

            fputcsv($handle, [
                'Waktu Bayar',
                'Kode Booking',
                'Kode Tiket',
                'Nama Tamu',
                'Paket Wisata',
                'Jenis Bayar',
                'Metode',
                'Nominal (Rp)',
                'Verifikator'
            ]);

            foreach ($report['payments'] as $pay) {
                fputcsv($handle, [
                    optional($pay->paid_at)->format('Y-m-d H:i')
                        ?? $pay->created_at->format('Y-m-d H:i'),
                    $pay->reservation?->booking_code ?? '-',
                    $pay->reservation?->ticket_code ?? '-',
                    $pay->reservation?->customer_name ?? '-',
                    $pay->reservation?->package?->name ?? '-',
                    $pay->typeLabel(),
                    $pay->methodLabel(),
                    (int) $pay->amount,
                    $pay->verifier?->name ?? '-',
                ]);
            }

            fputcsv($handle, []);

            // Bagian 3: Transaksi Walk-In
            fputcsv($handle, [
                'RINCIAN TRANSAKSI TIKET WALK-IN'
            ]);

            fputcsv($handle, [
                'Waktu Transaksi',
                'Kode Transaksi',
                'Jenis Tiket',
                'Qty',
                'Harga Satuan (Rp)',
                'Total (Rp)',
                'Metode',
                'Kasir'
            ]);

            foreach ($report['walkins'] as $tx) {
                fputcsv($handle, [
                    $tx->created_at->format('Y-m-d H:i'),
                    $tx->transaction_code,
                    $tx->ticket_type,
                    (int) $tx->quantity,
                    (int) $tx->unit_price,
                    (int) $tx->total_amount,
                    $tx->methodLabel(),
                    $tx->cashier?->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $startInput = $request->query(
            'start_date',
            now()->subDays(14)->toDateString()
        );

        $endInput = $request->query(
            'end_date',
            now()->toDateString()
        );

        $start = Carbon::parse($startInput)->startOfDay();
        $end = Carbon::parse($endInput)->endOfDay();

        if ($start->gt($end)) {
            [$start, $end] = [
                $end->copy()->startOfDay(),
                $start->copy()->endOfDay()
            ];
        }

        return [$start, $end];
    }

    private function buildReportData(
        Carbon $startDate,
        Carbon $endDate
    ): array {
        $payments = Payment::with([
            'reservation.package',
            'verifier'
        ])
            ->where('status', Payment::STATUS_VERIFIED)
            ->whereBetween(
                DB::raw('COALESCE(paid_at, created_at)'),
                [$startDate, $endDate]
            )
            ->orderByDesc('paid_at')
            ->get();

        $walkins = WalkinTransaction::with('cashier')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $dailyMap = [];

        foreach ($payments as $pay) {
            $d = ($pay->paid_at ?? $pay->created_at)->toDateString();

            if (!isset($dailyMap[$d])) {
                $dailyMap[$d] = [
                    'date' => $d,
                    'online_count' => 0,
                    'online_total' => 0,
                    'walkin_count' => 0,
                    'walkin_total' => 0,
                    'grand_total' => 0,
                ];
            }

            $dailyMap[$d]['online_count']++;
            $dailyMap[$d]['online_total'] += (int) $pay->amount;
            $dailyMap[$d]['grand_total'] += (int) $pay->amount;
        }

        foreach ($walkins as $tx) {
            $d = $tx->created_at->toDateString();

            if (!isset($dailyMap[$d])) {
                $dailyMap[$d] = [
                    'date' => $d,
                    'online_count' => 0,
                    'online_total' => 0,
                    'walkin_count' => 0,
                    'walkin_total' => 0,
                    'grand_total' => 0,
                ];
            }

            $dailyMap[$d]['walkin_count']++;
            $dailyMap[$d]['walkin_total'] += (int) $tx->total_amount;
            $dailyMap[$d]['grand_total'] += (int) $tx->total_amount;
        }

        krsort($dailyMap);

        $onlineRevenue = (int) $payments->sum('amount');
        $walkinRevenue = (int) $walkins->sum('total_amount');

        $methodTotals = [
            'qris' =>
                (int) $payments
                    ->where('payment_method', Payment::METHOD_QRIS)
                    ->sum('amount')
                +
                (int) $walkins
                    ->where('payment_method', WalkinTransaction::METHOD_QRIS)
                    ->sum('total_amount'),

            'cash' =>
                (int) $payments
                    ->where('payment_method', Payment::METHOD_CASH)
                    ->sum('amount')
                +
                (int) $walkins
                    ->where('payment_method', WalkinTransaction::METHOD_CASH)
                    ->sum('total_amount'),

            'transfer_manual' =>
                (int) $payments
                    ->where('payment_method', Payment::METHOD_TRANSFER)
                    ->sum('amount'),
        ];

        return [
            'payments' => $payments,
            'walkins' => $walkins,
            'daily' => array_values($dailyMap),

            'summary' => [
                'online_revenue' => $onlineRevenue,
                'online_count' => $payments->count(),
                'walkin_revenue' => $walkinRevenue,
                'walkin_count' => $walkins->count(),
                'walkin_tickets' => (int) $walkins->sum('quantity'),
                'total_revenue' => $onlineRevenue + $walkinRevenue,
                'total_transactions' => $payments->count()
                    + $walkins->count(),
                'by_method' => $methodTotals,
            ],
        ];
    }
}
