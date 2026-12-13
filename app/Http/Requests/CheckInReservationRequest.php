<?php
 
namespace App\Http\Requests;
 
use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
 
class CheckInReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('kasir');
    }
 
    public function rules(): array
    {
        $reservation = $this->route('reservation');
        $isOutbound = $reservation instanceof Reservation && $reservation->package->isOutbound();
 
        // Outbound & Gathering adalah tiket wisata reguler rombongan - tidak perlu tenda
        if ($isOutbound) {
            return [
                'tent_id' => ['nullable'],
            ];
        }
 
        return [
            'tent_id' => ['required', 'exists:tents,id'],
        ];
    }
 
    public function messages(): array
    {
        return [
            'tent_id.required' => 'Pilih nomor lahan tenda yang kosong untuk tamu Camping Ground.',
            'tent_id.exists' => 'Lahan tenda yang dipilih tidak ditemukan.',
        ];
    }
}
