<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'email',
    'phone',
    'password',
    'role',
    'is_active',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function receivedMriRequests(): HasMany
    {
        return $this->hasMany(MriRequest::class, 'received_by_user_id');
    }

    public function statusChanges(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class, 'changed_by_user_id');
    }

    public function performedMriRequests(): HasMany
    {
        return $this->hasMany(MriRequest::class, 'done_by_user_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && in_array($this->role, ['admin', 'nurse', 'archive', 'radiologist'], true);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRadiologist(): bool
    {
        return $this->role === 'radiologist';
    }
}
