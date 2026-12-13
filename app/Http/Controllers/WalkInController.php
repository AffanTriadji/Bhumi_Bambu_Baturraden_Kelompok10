<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\StoreWalkInRequest;
use App\Models\WalkinTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
 
class WalkInController extends Controller
{
    /**
     * POS Kasir Walk-In: Penjualan Tiket Reguler (Rp 15.000 - Akses Semua Wisata) via QRIS
     */
    public function index(Request $request): View
    {
        $date = $request->query('date', now()->toDateString());
 
        $transactions = WalkinTransaction::with('cashier')
            ->whereDate('created_at', $date)
            ->latest()
            ->get();
 
        $todayStats = [
            'count' => $transactions->count(),
            'tickets_sold' => $transactions->sum('quantity'),
            'revenue' => $transactions->sum('total_amount'),
        ];
 
        $ticketType = WalkinTransaction::DEFAULT_TICKET_TYPE;
        $unitPrice = WalkinTransaction::DEFAULT_UNIT_PRICE;
 
        return view('walkin.index', compact('transactions', 'todayStats', 'ticketType', 'unitPrice', 'date'));
    }
 
    public function store(StoreWalkInRequest $request): RedirectResponse
    {
        $quantity = (int) $request->validated('quantity');
        $method = $request->validated('payment_method') ?? WalkinTransaction::METHOD_QRIS;
        $unitPrice = WalkinTransaction::DEFAULT_UNIT_PRICE;
        $totalAmount = $quantity * $unitPrice;
 
        $tx = WalkinTransaction::create([
            'transaction_code' => WalkinTransaction::generateTransactionCode(),
            'cashier_id' => $request->user()->id,
            'ticket_type' => WalkinTransaction::DEFAULT_TICKET_TYPE,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_amount' => $totalAmount,
            'payment_method' => $method,
        ]);
 
        return redirect()->route('kasir.walkin.receipt', $tx)
            ->with('success', "Transaksi Walk-In {$tx->transaction_code} ({$tx->methodLabel()}) berhasil dicatat. Siap cetak struk tiket.");
    }
 
    /**
     * Halaman Struk / Tiket Siap Print
     */
    public function receipt(WalkinTransaction $walkin): View
    {
        $walkin->load('cashier');
 
        return view('walkin.receipt', compact('walkin'));
    }
 
    public function destroy(WalkinTransaction $walkin): RedirectResponse
    {
        $code = $walkin->transaction_code;
        $walkin->delete();
 
        return redirect()->route('kasir.walkin.index')
            ->with('success', "Transaksi {$code} telah dihapus.");
    }
}
