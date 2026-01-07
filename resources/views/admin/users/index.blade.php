@extends('admin.layout')

@section('title', 'Хэрэглэгч - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Хэрэглэгчийн жагсаалт</h1>
        @if(Auth::user()->hasPermission('add_users'))
        <a href="{{ route('admin.users.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
            + Шинэ хэрэглэгч нэмэх
        </a>
        @endif
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Зураг</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Нэр</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Имэйл</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Эрх</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Бүртгэсэн</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem;">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #e0e0e0;">
                        @else
                            <div style="width: 50px; height: 50px; background: #95a5a6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.25rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td style="padding: 1rem; font-weight: 500; color: #2c3e50;">{{ $user->name }}</td>
                    <td style="padding: 1rem; color: #7f8c8d;">{{ $user->email }}</td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 12px; font-size: 0.875rem;">
                            {{ $user->role->display_name ?? 'Байхгүй' }}
                        </span>
                    </td>
                    <td style="padding: 1rem; text-align: center; color: #7f8c8d; font-size: 0.875rem;">
                        {{ $user->created_at->format('Y-m-d') }}
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            @if(Auth::user()->hasPermission('edit_users'))
                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Засах
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('delete_users'))
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ хэрэглэгчийг устгахдаа итгэлтэй байна уу?');" 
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
                    <td colspan="6" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                        Хэрэглэгч олдсонгүй.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $users->links() }}
    </div>
</div>
@endsection
