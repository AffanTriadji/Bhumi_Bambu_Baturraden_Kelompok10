<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Payment extends Model
{
    use HasFactory;
 
    public const TYPE_DP = 'dp';
    public const TYPE_PELUNASAN_ONLINE = 'pelunasan_online';
    public const TYPE_PELUNASAN_ONSITE = 'pelunasan_onsite';
 
    public const METHOD_QRIS = 'qris';
    public const METHOD_TRANSFER = 'transfer_manual';
    public const METHOD_CASH = 'cash';
 
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';
 
    protected $fillable = [
        'reservation_id',
        'payment_type',
        'payment_method',
        'amount',
        'proof_image',
        'status',
        'verified_by',
        'paid_at',
    ];
 
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }
 
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
 
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
 
    public function typeLabel(): string
    {
        return match ($this->payment_type) {
            self::TYPE_DP => 'DP 50%',
            self::TYPE_PELUNASAN_ONLINE => 'Pelunasan Online (100%)',
            self::TYPE_PELUNASAN_ONSITE => 'Pelunasan di Lokasi (Front Desk)',
            default => ucfirst(str_replace('_', ' ', $this->payment_type)),
        };
    }
 
    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            self::METHOD_QRIS => 'QRIS',
            self::METHOD_TRANSFER => 'Transfer Bank Manual',
            self::METHOD_CASH => 'Tunai (Cash)',
            default => strtoupper($this->payment_method),
        };
    }
 
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_REJECTED => 'Ditolak',
            default => ucfirst($this->status),
        };
    }
 
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_VERIFIED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_REJECTED => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}