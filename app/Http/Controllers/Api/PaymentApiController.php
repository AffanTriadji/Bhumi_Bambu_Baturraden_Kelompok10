<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
 
class PaymentApiController extends Controller
{
    /**
     * GET /api/v1/payments (khusus Admin & Kasir)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $status = $request->query('status');
 
        $query = Payment::with(['reservation', 'verifier'])->latest('paid_at');
 
        if (in_array($status, [Payment::STATUS_PENDING, Payment::STATUS_VERIFIED, Payment::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        }
 
        return PaymentResource::collection($query->get());
    }
 
    /**
     * GET /api/v1/payments/{payment} (khusus Admin & Kasir)
     */
    public function show(Payment $payment): PaymentResource
    {
        $payment->load(['reservation', 'verifier']);
 
        return new PaymentResource($payment);
    }
}
