<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_users'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $users = User::with('role')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    
    public function create()
    {
        abort_unless(Auth::user()->hasPermission('add_users'), 403, 'Танд хэрэглэгч нэмэх эрх байхгүй байна.');
        
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('add_users'), 403, 'Танд хэрэглэгч нэмэх эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $validated['password'] = Hash::make($validated['password']);
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }
        
        User::create($validated);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Хэрэглэгч амжилттай нэмэгдлээ!');
    }
    
    public function edit(User $user)
    {
        abort_unless(Auth::user()->hasPermission('edit_users'), 403, 'Танд хэрэглэгч засварлах эрх байхгүй байна.');
        
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }
    
    public function update(Request $request, User $user)
    {
        abort_unless(Auth::user()->hasPermission('edit_users'), 403, 'Танд хэрэглэгч засварлах эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role_id' => 'required|exists:roles,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }
        
        $user->update($validated);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Хэрэглэгч амжилттай шинэчлэгдлээ!');
    }
    
    public function destroy(User $user)
    {
        abort_unless(Auth::user()->hasPermission('delete_users'), 403, 'Танд хэрэглэгч устгах эрх байхгүй байна.');
        
        if ($user->articles()->count() > 0) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Энэ хэрэглэгчид холбогдсон мэдээ байгаа тул устгах боломжгүй!');
        }
        
        // Delete avatar if exists
        if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
            \Storage::disk('public')->delete($user->avatar);
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Хэрэглэгч амжилттай устгагдлав!');
    }
}
