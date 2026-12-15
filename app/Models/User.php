<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * « role » n'est volontairement PAS assignable en masse :
     * il ne peut être modifié que via forceFill() / attribution explicite.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'phone', 'password'];

    /** @var list<string> */
    protected $hidden = ['password', 'remember_token'];

    protected $attributes = [
        'role' => 'customer',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function makeAdmin(): static
    {
        $this->role = UserRole::Admin;
        $this->save();

        return $this;
    }
}
