<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'username',
        'full_name',
        'email',
        'password_hash',
        'role',
        'department',
        'is_active',
        'last_login',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function directPermissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permission', 'user_id', 'permission_id');
    }

    public function roleRecord(): ?Role
    {
        $roleName = strtolower((string) ($this->role ?: 'user'));
        if ($roleName === 'staff') {
            $roleName = 'user';
        }

        return Role::with('permissions')->where('name', $roleName)->first();
    }

    public function effectivePermissions(): array
    {
        $role = $this->roleRecord();
        $rolePerms = $role ? $role->permissions->pluck('name')->all() : [];
        $userPerms = $this->directPermissions()->pluck('name')->all();

        return array_values(array_unique(array_merge($rolePerms, $userPerms)));
    }

    public function hasPermission(string $permission): bool
    {
        $roleName = strtolower((string) ($this->role ?: ''));
        if ($roleName === 'admin') {
            return true;
        }

        $perms = $this->effectivePermissions();
        foreach (explode('|', $permission) as $candidate) {
            if (in_array(trim($candidate), $perms, true)) {
                return true;
            }
        }

        return false;
    }
}
