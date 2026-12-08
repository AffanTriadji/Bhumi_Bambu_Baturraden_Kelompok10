<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Package extends Model
{
    use HasFactory;
 
    public const CATEGORY_CAMPING = 'camping_ground';
    public const CATEGORY_OUTBOUND = 'outbound_gathering';
 
    protected $fillable = [
        'name',
        'category',
        'description',
        'facilities',
        'price',
        'duration',
        'min_capacity',
        'max_capacity',
        'check_in_time',
        'check_out_time',
        'image',
        'is_active',
    ];
 
    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'price' => 'integer',
            'min_capacity' => 'integer',
            'max_capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }
 
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
 
    public function categoryLabel(): string
    {
        return match ($this->category) {
            self::CATEGORY_CAMPING => 'Camping Ground',
            self::CATEGORY_OUTBOUND => 'Outbound & Gathering',
            default => ucfirst(str_replace('_', ' ', $this->category)),
        };
    }
 
    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
 
    public function isOutbound(): bool
    {
        return $this->category === self::CATEGORY_OUTBOUND;
    }
 
    /**
     * Calculate total price based on category, guest count, and nights.
     * Camping Ground: price per paket tenda per malam (price * duration_nights)
     * Outbound & Gathering: price per peserta harian (price * guest_count)
     */
    public function calculateTotalPrice(int $guestCount, int $nights = 1): int
    {
        if ($this->isOutbound()) {
            return $this->price * max($guestCount, $this->min_capacity);
        }
 
        return $this->price * max(1, $nights);
    }
 
    public function priceUnitLabel(): string
    {
        return $this->isOutbound() ? '/ orang' : '/ malam';
    }
}
