<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email',
        'adress',
        'storage_limit',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'password' => 'hashed',
        ];
    }

    public function roles()
{
    return $this->belongsToMany(Role::class);
}

public function documents()
{
    return $this->hasMany(Document::class);
}

public function hasRole(string $role): bool
{
    return $this->roles->contains('name', $role);
}

public function usedStorage(): int
{
    return (int) $this->documents()->sum('size');
}

public function remainingStorage(): int
{
    return max(0, $this->storage_limit - $this->usedStorage());
}
}
