<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'avatar_path', 'is_active', 'permissions'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin_rt';
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (file_exists(public_path('uploads/' . $this->avatar_path))) {
            return asset('uploads/' . $this->avatar_path);
        }

        return route('media.show', ['path' => $this->avatar_path]);
    }

    public static function defaultPermissionsForRole(string $role): array
    {
        if ($role === 'admin_rt') {
            return [
                'can_export' => true,
                'can_delete' => true,
                'can_manage_masters' => true,
                'can_manage_users' => true,
            ];
        }

        return [
            'can_export' => true,
            'can_delete' => false,
            'can_manage_masters' => false,
            'can_manage_users' => false,
        ];
    }

    public function hasPermission(string $key): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $perms = $this->permissions;
        if (is_array($perms) && array_key_exists($key, $perms)) {
            return (bool) $perms[$key];
        }

        return (bool) (self::defaultPermissionsForRole($this->role)[$key] ?? false);
    }
}
