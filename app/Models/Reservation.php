<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
 
class Reservation extends Model
{
    use HasFactory;
 
    public const SCHEME_DP_50 = 'dp_50';
    public const SCHEME_LUNAS_100 = 'lunas_100';
 
    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_CHECK_IN = 'check_in';
    public const STATUS_CHECK_OUT = 'check_out';
 
    protected $fillable = [
        'booking_code',
        'ticket_code',
        'user_id',
        'package_id',
        'tent_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'check_in_date',
        'duration_nights',
        'check_out_date',
        'guest_count',
        'total_price',
        'payment_scheme',
        'amount_paid',
        'remaining_balance',
        'status',
        'rejection_reason',
        'notes',
    ];
 
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'duration_nights' => 'integer',
            'check_out_date' => 'date',
            'guest_count' => 'integer',
            'total_price' => 'integer',
            'amount_paid' => 'integer',
            'remaining_balance' => 'integer',
        ];
    }
 
    public function computedCheckOutDate(): \Carbon\Carbon
    {
        if ($this->check_out_date) {
            return $this->check_out_date->copy();
        }
 
        if ($this->package && $this->package->isOutbound()) {
            return $this->check_in_date->copy();
        }
 
        return $this->check_in_date->copy()->addDays(max(1, (int) ($this->duration_nights ?? 1)));
    }
 
    public function durationLabel(): string
    {
        if ($this->package && $this->package->isOutbound()) {
            return '1 hari (harian)';
        }
 
        $nights = max(1, (int) ($this->duration_nights ?? 1));
 
        return "{$nights} malam";
    }
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
 
    public function tent(): BelongsTo
    {
        return $this->belongsTo(Tent::class);
    }
 
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }
 
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }
 
    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class)->latest();
    }
 
    public function isPaidOff(): bool
    {
        return $this->remaining_balance <= 0 && $this->amount_paid >= $this->total_price;
    }
 
    public function paymentStatusLabel(): string
    {
        if ($this->status === self::STATUS_DITOLAK) {
            return 'Pembayaran Ditolak';
        }
        if ($this->status === self::STATUS_MENUNGGU_VERIFIKASI) {
            return 'Menunggu Verifikasi';
        }
        return $this->isPaidOff() ? 'Lunas 100%' : 'DP 50% (Sisa Tagihan)';
    }
 
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_CHECK_IN => 'Check-In',
            self::STATUS_CHECK_OUT => 'Check-Out',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
 
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_VERIFIKASI => 'badge-amber',
            self::STATUS_DISETUJUI => 'badge-green',
            self::STATUS_DITOLAK => 'badge-red',
            self::STATUS_CHECK_IN => 'badge-blue',
            self::STATUS_CHECK_OUT => 'badge-neutral',
            default => 'badge-neutral',
        };
    }
 
    public function schemeLabel(): string
    {
        return $this->payment_scheme === self::SCHEME_LUNAS_100 ? 'Lunas 100%' : 'DP 50%';
    }
 
    public static function generateBookingCode(): string
    {
        do {
            $code = 'BB-' . now()->format('Y') . strtoupper(Str::random(4));
        } while (self::where('booking_code', $code)->exists());
 
        return $code;
    }
 
    public static function generateTicketCode(): string
    {
        do {
            $code = 'TKT-BB-' . now()->format('ym') . '-' . strtoupper(Str::random(5));
        } while (self::where('ticket_code', $code)->exists());
 
        return $code;
    }
 
    public static function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
