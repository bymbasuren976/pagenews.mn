@extends('admin.layout')

@section('title', 'Сэтгэгдэл - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Сэтгэгдлүүд</h1>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Нэр</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Сэтгэгдэл</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Мэдээ</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Төлөв</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem;">
                        <div style="font-weight: 500; color: #2c3e50; margin-bottom: 0.25rem;">{{ $comment->name }}</div>
                        <div style="font-size: 0.875rem; color: #7f8c8d;">{{ $comment->created_at->format('Y-m-d H:i') }}</div>
                        @if($comment->email)
                            <div style="font-size: 0.875rem; color: #7f8c8d;">{{ $comment->email }}</div>
                        @endif
                    </td>
                    <td style="padding: 1rem; max-width: 300px;">
                        <p style="margin: 0; color: #495057;">{{ Str::limit($comment->comment, 100) }}</p>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('article.show', $comment->article->slug) }}" target="_blank" style="color: #3498db; text-decoration: none;">
                            {{ Str::limit($comment->article->title, 50) }}
                        </a>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($comment->is_approved)
                            <span style="padding: 0.25rem 0.75rem; background: #d4edda; color: #155724; border-radius: 12px; font-size: 0.875rem;">Харагдаж байна</span>
                        @else
                            <span style="padding: 0.25rem 0.75rem; background: #fff3cd; color: #856404; border-radius: 12px; font-size: 0.875rem;">Нуугдсан</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                            @if(Auth::user()->hasPermission('edit_comments'))
                            <form action="{{ route('admin.comments.toggle', $comment->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        style="padding: 0.5rem 0.75rem; background: {{ $comment->is_approved ? '#f39c12' : '#27ae60' }}; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                                    {{ $comment->is_approved ? 'Нуух' : 'Харуулах' }}
                                </button>
                            </form>
                            @endif
                            
                            @if(Auth::user()->hasPermission('delete_comments'))
                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ сэтгэгдлийг устгахдаа итгэлтэй байна уу?');" 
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
                    <td colspan="5" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                        Сэтгэгдэл олдсонгүй.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $comments->links() }}
    </div>
</div>
@endsection
