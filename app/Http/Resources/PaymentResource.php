<?php
 
namespace App\Http\Resources;
 
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
 
class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reservation_id' => $this->reservation_id,
            'booking_code' => $this->reservation?->booking_code,
            'customer_name' => $this->reservation?->customer_name,
            'payment_type' => $this->payment_type,
            'payment_type_label' => $this->typeLabel(),
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->methodLabel(),
            'amount' => (int) $this->amount,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'verified_by' => $this->verifier?->name,
            'paid_at' => optional($this->paid_at)->toIso8601String(),
        ];
    }
}
