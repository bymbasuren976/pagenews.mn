<?php

namespace App\Models;

use TCG\Voyager\Models\Role as VoyagerRole;
use TCG\Voyager\Facades\Voyager;

class Role extends VoyagerRole
{
    protected $fillable = [
        'name',
        'display_name',
    ];

    /**
     * Get the users that have this role.
     * Override Voyager's complex union query with simple hasMany.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * Check if role has a specific permission by key.
     */
    public function hasPermission($permissionKey)
    {
        return $this->permissions()->where('key', $permissionKey)->exists();
    }
}
