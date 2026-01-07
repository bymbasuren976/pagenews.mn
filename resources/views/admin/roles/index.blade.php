@extends('admin.layout')

@section('title', 'Эрх - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Эрхийн жагсаалт</h1>
        @if(Auth::user()->hasPermission('add_roles'))
        <a href="{{ route('admin.roles.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
            + Шинэ эрх нэмэх
        </a>
        @endif
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Нэр</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Харуулах нэр</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Хэрэглэгчийн тоо</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem; font-family: monospace; color: #2c3e50;">{{ $role->name }}</td>
                    <td style="padding: 1rem; font-weight: 500; color: #2c3e50;">{{ $role->display_name }}</td>
                    <td style="padding: 1rem; text-align: center;">
                        <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 12px; font-size: 0.875rem;">
                            {{ $role->users_count }}
                        </span>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            @if(Auth::user()->hasPermission('edit_roles'))
                            <a href="{{ route('admin.roles.permissions', $role->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #9b59b6; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Зөвшөөрөл
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('edit_roles'))
                            <a href="{{ route('admin.roles.edit', $role->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Засах
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('delete_roles'))
                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ эрхийг устгахдаа итгэлтэй байна уу?');" 
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="padding: 0.5rem 0.75rem; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                                    Устгах
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                        Эрх олдсонгүй. Эхний эрхээ нэмнэ үү!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $roles->links() }}
    </div>
</div>
@endsection
