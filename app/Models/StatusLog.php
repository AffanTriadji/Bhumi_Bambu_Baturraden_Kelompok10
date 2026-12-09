<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class StatusLog extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'reservation_id',
        'user_id',
        'old_status',
        'new_status',
        'note',
    ];
 
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function newStatusLabel(): string
    {
        return match ($this->new_status) {
            Reservation::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            Reservation::STATUS_DISETUJUI => 'Disetujui',
            Reservation::STATUS_DITOLAK => 'Ditolak',
            Reservation::STATUS_CHECK_IN => 'Check-In',
            Reservation::STATUS_CHECK_OUT => 'Check-Out',
            'lunas' => 'Lunas 100%',
            default => ucfirst(str_replace('_', ' ', $this->new_status)),
        };
    }
 
    public static function record(
        Reservation $reservation,
        ?string $oldStatus,
        string $newStatus,
        ?int $userId = null,
        ?string $note = null
    ): self {
        return self::create([
            'reservation_id' => $reservation->id,
            'user_id' => $userId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'note' => $note,
        ]);
    }
}
