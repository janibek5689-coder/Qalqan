<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // role $fillable-де жоқ: тіркелу арқылы өзін психолог (admin) ете алмау үшін
    protected $fillable = ['name', 'email', 'password', 'rank', 'unit_id', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    // Профиль суреті немесе аты-жөнінің бас әріптері
    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/u', trim($this->name)))->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
