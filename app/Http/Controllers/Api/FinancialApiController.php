<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\WalkinTransaction;
use Illuminate\Http\JsonResponse;

class FinancialApiController extends Controller
{
    public function summary(): JsonResponse
    {
        $payments = Payment::where('status', Payment::STATUS_VERIFIED)->get();
        $walkins = WalkinTransaction::all();

        $onlineRevenue = (int) $payments->sum('amount');
        $walkinRevenue = (int) $walkins->sum('total_amount');

        return response()->json([
            'data' => [
                'online_revenue' => $onlineRevenue,
                'online_transactions' => $payments->count(),
                'walkin_revenue' => $walkinRevenue,
                'walkin_transactions' => $walkins->count(),
                'total_revenue' => $onlineRevenue + $walkinRevenue,
                'by_method' => [
                    'qris' => (int) $payments->where('payment_method', Payment::METHOD_QRIS)->sum('amount')
                        + (int) $walkins->where('payment_method', WalkinTransaction::METHOD_QRIS)->sum('total_amount'),
                    'cash' => (int) $payments->where('payment_method', Payment::METHOD_CASH)->sum('amount')
                        + (int) $walkins->where('payment_method', WalkinTransaction::METHOD_CASH)->sum('total_amount'),
                    'transfer_manual' => (int) $payments->where('payment_method', Payment::METHOD_TRANSFER)->sum('amount'),
                ],
            ],
        ], 200);
    }
}
