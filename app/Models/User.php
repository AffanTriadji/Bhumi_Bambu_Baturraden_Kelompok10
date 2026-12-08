<?php
 
namespace App\Models;
 
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
 
#[Fillable(['name', 'email', 'password', 'phone_number', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;
 
    public const ROLE_VISITOR = 'visitor';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_KASIR = 'kasir';
    public const ROLE_OPERASIONAL = 'operasional';
    public const ROLE_MANAGEMENT = 'management';
 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
 
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
 
    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }
 
    public function walkinTransactions(): HasMany
    {
        return $this->hasMany(WalkinTransaction::class, 'cashier_id');
    }
 
    public function isRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
 
    public function isStaff(): bool
    {
        return in_array($this->role, [
            self::ROLE_ADMIN,
            self::ROLE_KASIR,
            self::ROLE_OPERASIONAL,
            self::ROLE_MANAGEMENT,
        ], true);
    }
 
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_VISITOR => 'Pengunjung',
            self::ROLE_ADMIN => 'Admin Verifikasi',
            self::ROLE_KASIR => 'Kasir & Front Desk',
            self::ROLE_OPERASIONAL => 'Petugas Operasional',
            self::ROLE_MANAGEMENT => 'Management',
            default => ucfirst($this->role),
        };
    }
 
    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.verifications.index',
            self::ROLE_KASIR => 'kasir.frontdesk.index',
            self::ROLE_OPERASIONAL => 'operasional.tents.index',
            self::ROLE_MANAGEMENT => 'management.financial.index',
            default => 'visitor.reservations.index',
        };
    }
}
