<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleAdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_roles'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $roles = Role::withCount('users')->orderBy('name')->paginate(20);
        return view('admin.roles.index', compact('roles'));
    }
    
    public function create()
    {
        abort_unless(Auth::user()->hasPermission('add_roles'), 403, 'Танд эрх нэмэх эрх байхгүй байна.');
        
        return view('admin.roles.create');
    }
    
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('add_roles'), 403, 'Танд эрх нэмэх эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255|unique:roles,name',
            'display_name' => 'required|max:255',
        ]);
        
        Role::create($validated);
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Эрх амжилттай нэмэгдлээ!');
    }
    
    public function edit(Role $role)
    {
        abort_unless(Auth::user()->hasPermission('edit_roles'), 403, 'Танд эрх засварлах эрх байхгүй байна.');
        
        return view('admin.roles.edit', compact('role'));
    }
    
    public function update(Request $request, Role $role)
    {
        abort_unless(Auth::user()->hasPermission('edit_roles'), 403, 'Танд эрх засварлах эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255|unique:roles,name,' . $role->id,
            'display_name' => 'required|max:255',
        ]);
        
        $role->update($validated);
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Эрх амжилттай шинэчлэгдлээ!');
    }
    
    public function destroy(Role $role)
    {
        abort_unless(Auth::user()->hasPermission('delete_roles'), 403, 'Танд эрх устгах эрх байхгүй байна.');
        
        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Энэ эрхэд холбогдсон хэрэглэгч байгаа тул устгах боломжгүй!');
        }
        
        $role->delete();
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Эрх амжилттай устгагдлав!');
    }
}
