<?php
 
namespace App\Http\Requests;
 
use App\Models\WalkinTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
 
class StoreWalkInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('kasir');
    }
 
    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1', 'max:200'],
            'payment_method' => ['nullable', Rule::in([WalkinTransaction::METHOD_QRIS, WalkinTransaction::METHOD_CASH])],
        ];
    }
 
    public function messages(): array
    {
        return [
            'quantity.required' => 'Jumlah tiket wajib diisi.',
            'quantity.min' => 'Minimal pembelian 1 tiket.',
            'quantity.max' => 'Maksimal 200 tiket per transaksi.',
            'payment_method.in' => 'Metode pembayaran loket harus QRIS atau Tunai (Cash).',
        ];
    }
}
