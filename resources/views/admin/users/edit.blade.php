@extends('admin.layout')

@section('title', 'Хэрэглэгч засах - Админ Хэсэг')

@section('content')
<div>
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.users.index') }}" style="color: #3498db; text-decoration: none;">← Буцах</a>
        <h1 style="font-size: 2rem; color: #2c3e50; margin-top: 1rem;">Хэрэглэгч засах</h1>
    </div>
    
    @if($errors->any())
        <div style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px; margin-bottom: 1rem;">
            <ul style="list-style: none; padding: 0; margin: 0;">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Нэр *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Имэйл *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Шинэ нууц үг</label>
                <input type="password" name="password"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                <small style="color: #7f8c8d; font-size: 0.875rem;">Хоосон орхивол нууц үг солигдохгүй</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Эрх *</label>
                <select name="role_id" required
                        style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                    <option value="">-- Эрх сонгох --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Зураг</label>
                @if($user->avatar)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" 
                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid #e0e0e0;">
                        <p style="font-size: 0.875rem; color: #7f8c8d; margin-top: 0.5rem;">Одоогийн зураг</p>
                    </div>
                @endif
                <input type="file" name="avatar" accept="image/*"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                <small style="color: #7f8c8d; font-size: 0.875rem;">JPG, PNG, GIF (Хамгийн ихдээ 2MB). Шинэ зураг оруулахгүй бол хуучин зураг хэвээр үлдэнэ.</small>
            </div>
            
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 6px; margin-bottom: 1.5rem;">
                <div style="font-size: 0.875rem; color: #7f8c8d;">
                    <p style="margin: 0.25rem 0;"><strong>Бүртгэсэн:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</p>
                    <p style="margin: 0.25rem 0;"><strong>Мэдээний тоо:</strong> {{ $user->articles()->count() }}</p>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="padding: 0.875rem 2rem; background: #3498db; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                    Шинэчлэх
                </button>
                <a href="{{ route('admin.users.index') }}" 
                   style="padding: 0.875rem 2rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block;">
                    Цуцлах
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
