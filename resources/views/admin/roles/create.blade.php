@extends('admin.layout')

@section('title', 'Шинэ эрх нэмэх - Админ Хэсэг')

@section('content')
<div>
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.roles.index') }}" style="color: #3498db; text-decoration: none;">← Буцах</a>
        <h1 style="font-size: 2rem; color: #2c3e50; margin-top: 1rem;">Шинэ эрх нэмэх</h1>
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
    
    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Нэр (англиар) *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;"
                       placeholder="editor">
                <small style="color: #7f8c8d; font-size: 0.875rem;">Жишээ: admin, editor, user</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Харуулах нэр *</label>
                <input type="text" name="display_name" value="{{ old('display_name') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;"
                       placeholder="Редактор">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="padding: 0.875rem 2rem; background: #27ae60; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                    Хадгалах
                </button>
                <a href="{{ route('admin.roles.index') }}" 
                   style="padding: 0.875rem 2rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block;">
                    Цуцлах
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
