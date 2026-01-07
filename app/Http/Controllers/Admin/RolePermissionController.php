<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use TCG\Voyager\Models\Permission;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    /**
     * Show the form for editing role permissions.
     */
    public function edit(Role $role)
    {
        $excludeTables = ['menus', 'settings', 'menu_items', 'data_types', 'data_rows', 'translations', 'main'];
        
        $permissions = Permission::whereNotIn('table_name', $excludeTables)
            ->whereNotNull('table_name')
            ->where('table_name', '!=', '')
            ->get()
            ->groupBy('table_name');
            
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('admin.roles.permissions', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update role permissions.
     */
    public function update(Request $request, Role $role)
    {
        $permissions = $request->input('permissions', []);
        
        $role->permissions()->sync($permissions);
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Эрхийн зөвшөөрөл амжилттай шинэчлэгдлээ!');
    }
}
