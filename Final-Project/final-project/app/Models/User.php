<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 'role' sengaja tidak masuk $fillable supaya tidak bisa diisi dari form.
    protected $fillable = ['name', 'npm', 'telepon', 'email', 'password', 'foto'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}