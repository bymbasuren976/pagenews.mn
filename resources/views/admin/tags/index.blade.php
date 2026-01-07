@extends('admin.layout')

@section('title', 'Таг - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Тагийн жагсаалт</h1>
        @if(Auth::user()->hasPermission('add_tags'))
        <a href="{{ route('admin.tags.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
            + Шинэ таг нэмэх
        </a>
        @endif
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Нэр</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Slug</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Мэдээний тоо</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tags as $tag)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem; font-weight: 500; color: #2c3e50;">{{ $tag->name }}</td>
                    <td style="padding: 1rem; color: #7f8c8d; font-family: monospace;">{{ $tag->slug }}</td>
                    <td style="padding: 1rem; text-align: center;">
                        <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 12px; font-size: 0.875rem;">
                            {{ $tag->articles_count }}
                        </span>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            @if(Auth::user()->hasPermission('edit_tags'))
                            <a href="{{ route('admin.tags.edit', $tag->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Засах
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('delete_tags'))
                            <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ тагийг устгахдаа итгэлтэй байна уу?');" 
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
                        Таг олдсонгүй. Эхний тагаа нэмнэ үү!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $tags->links() }}
    </div>
</div>
@endsection
