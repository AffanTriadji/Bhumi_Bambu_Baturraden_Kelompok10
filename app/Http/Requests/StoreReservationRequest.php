<?php
 
namespace App\Http\Requests;
 
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
 
class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('visitor');
    }
 
    public function rules(): array
    {
        $package = Package::find($this->input('package_id'));
        $minCap = $package?->min_capacity ?? 1;
        $maxCap = $package?->max_capacity ?? 200;
 
        return [
            'package_id' => ['required', 'exists:packages,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'min:10', 'max:25'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_nights' => ['nullable', 'integer', 'min:1', 'max:7'],
            'guest_count' => ['required', 'integer', "min:{$minCap}", "max:{$maxCap}"],
            'payment_scheme' => ['required', Rule::in([Reservation::SCHEME_DP_50, Reservation::SCHEME_LUNAS_100])],
            'payment_method' => ['required', Rule::in([Payment::METHOD_QRIS, Payment::METHOD_TRANSFER])],
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
 
    public function messages(): array
    {
        return [
            'package_id.required' => 'Silakan pilih paket wisata terlebih dahulu.',
            'check_in_date.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'duration_nights.min' => 'Lama menginap minimal 1 malam.',
            'duration_nights.max' => 'Lama menginap maksimal 7 malam per pemesanan.',
            'guest_count.min' => 'Jumlah peserta kurang dari kapasitas minimal paket (:min orang).',
            'guest_count.max' => 'Jumlah peserta melebihi kapasitas maksimal paket (:max orang).',
            'proof_image.required' => 'Bukti pembayaran wajib diunggah untuk mengajukan reservasi.',
            'proof_image.mimes' => 'Format bukti pembayaran harus JPG, PNG, WEBP, atau PDF.',
            'proof_image.max' => 'Ukuran file bukti pembayaran maksimal 3 MB.',
        ];
    }
}
