<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
 
class WalkinTransaction extends Model
{
    use HasFactory;
 
    public const DEFAULT_TICKET_TYPE = 'Tiket Reguler';
    public const DEFAULT_UNIT_PRICE = 15000;
 
    public const METHOD_QRIS = 'qris';
    public const METHOD_CASH = 'cash';
 
    protected $fillable = [
        'transaction_code',
        'cashier_id',
        'ticket_type',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_method',
    ];
 
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
        ];
    }
 
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }
 
    public static function generateTransactionCode(): string
    {
        do {
            $code = 'WI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('transaction_code', $code)->exists());
 
        return $code;
    }
 
    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            self::METHOD_CASH => 'Tunai (Cash)',
            default => 'QRIS',
        };
    }
 
    public static function ticketOptions(): array
    {
        return [
            self::DEFAULT_TICKET_TYPE => self::DEFAULT_UNIT_PRICE,
        ];
    }
}