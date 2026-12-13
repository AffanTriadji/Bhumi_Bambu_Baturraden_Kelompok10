<?php
 
namespace App\Http\Requests;
 
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
 
class ResubmitPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $reservation = $this->route('reservation');
 
        return $this->user()
            && $this->user()->isRole('visitor')
            && $reservation instanceof Reservation
            && $reservation->user_id === $this->user()->id
            && $reservation->status === Reservation::STATUS_DITOLAK;
    }
 
    public function rules(): array
    {
        return [
            'payment_scheme' => ['required', Rule::in([Reservation::SCHEME_DP_50, Reservation::SCHEME_LUNAS_100])],
            'payment_method' => ['required', Rule::in([Payment::METHOD_QRIS, Payment::METHOD_TRANSFER])],
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
 
    public function messages(): array
    {
        return [
            'proof_image.required' => 'Silakan unggah bukti pembayaran baru yang jelas.',
            'proof_image.mimes' => 'Format file bukti bayar harus JPG, PNG, WEBP, atau PDF.',
            'proof_image.max' => 'Ukuran file maksimal 3 MB.',
        ];
    }
}
