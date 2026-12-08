<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tent extends Model
{
    use HasFactory;

    public const STATUS_KOSONG = 'kosong';
    public const STATUS_PENUH = 'penuh';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'tent_number',
        'name',
        'capacity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservation(): HasOne
    {
        return $this->hasOne(Reservation::class)
            ->where('status', Reservation::STATUS_CHECK_IN)
            ->latestOfMany();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_KOSONG => 'Kosong',
            self::STATUS_PENUH => 'Penuh',
            self::STATUS_MAINTENANCE => 'Maintenance',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_KOSONG => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_PENUH => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_MAINTENANCE => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}
