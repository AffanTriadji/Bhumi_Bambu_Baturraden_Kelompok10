<?php
 
namespace App\Http\Resources;
 
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
 
class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_code' => $this->booking_code,
            'ticket_code' => $this->ticket_code,
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'check_in_date' => $this->check_in_date?->toDateString(),
            'check_out_date' => $this->computedCheckOutDate()->toDateString(),
            'duration_nights' => (int) ($this->duration_nights ?? 1),
            'duration_label' => $this->durationLabel(),
            'guest_count' => (int) $this->guest_count,
            'total_price' => (int) $this->total_price,
            'amount_paid' => (int) $this->amount_paid,
            'remaining_balance' => (int) $this->remaining_balance,
            'payment_scheme' => $this->payment_scheme,
            'is_paid_off' => $this->isPaidOff(),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'package' => $this->whenLoaded('package', fn () => [
                'id' => $this->package->id,
                'name' => $this->package->name,
                'category' => $this->package->category,
            ]),
            'tent' => $this->whenLoaded('tent', fn () => $this->tent ? [
                'id' => $this->tent->id,
                'tent_number' => $this->tent->tent_number,
                'name' => $this->tent->name,
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
