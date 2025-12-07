<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser, HasName
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'organization_name',
        'email',
        'password',
        'status',
        'org_type',
        'country',
        'city',
        'phone_main',
        'phone_extra_1',
        'phone_extra_2',
        'legal_address',
        'cargo_type',
        'avatar'
    ];

    public function isProfileComplete(): bool
    {
        return !empty($this->name)
        && !empty($this->phone_main)
        && !empty($this->organization_name)
        && !empty($this->country)
        && !empty($this->city);
    }

    public function getAvatarUrl(): ?string
    {
     return $this->avatar ? asset('storage/' . $this->avatar) : null;
 }

 public function getFilamentAvatarUrl(): ?string
 {
  return $this->avatar ? asset('storage/' . $this->avatar) : null;
}

protected $hidden = ['password', 'remember_token'];

protected $casts = [
    'email_verified_at' => 'datetime',
];

public function getFilamentName(): string
{
    return $this->name ?: $this->email;
}

    /**
     * 🔒 Доступ к панели Filament только для админа.
     */
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        return 1;
    }

    public function documents()
    {
        return $this->hasMany(\App\Models\UserDocument::class);
    }

    // удобные проверки
    public function isActive(): bool { return $this->status === 'active' && !$this->trashed(); }
    public function isDeactivated(): bool { return $this->status === 'deactivated'; }
}