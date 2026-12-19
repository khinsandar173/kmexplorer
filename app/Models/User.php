<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Accessor/mutator for role with safe fallback to UserRole::USER.
     */
    protected function role(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): UserRole {
                if ($value instanceof UserRole) {
                    return $value;
                }

                if (isset($attributes['role'])) {
                    return UserRole::tryFrom((string) $attributes['role']) ?? UserRole::USER;
                }

                return UserRole::USER;
            },
            set: function (UserRole|string $value): array {
                $roleEnum = $value instanceof UserRole ? $value : (UserRole::tryFrom($value) ?? UserRole::USER);

                return ['role' => $roleEnum->value];
            }
        );
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            UserRole::ADMIN => 'admin.dashboard',
            UserRole::USER => 'user.dashboard',
        };
    }

    public function setRole(UserRole|string $role): void
    {
        $roleValue = $role instanceof UserRole ? $role->value : $role;
        $roleEnum = UserRole::tryFrom($roleValue) ?? UserRole::USER;
        $this->attributes['role'] = $roleEnum->value;
    }
}
