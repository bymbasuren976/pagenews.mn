@extends('admin.layout')

@section('title', 'Мэдээ - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Мэдээний жагсаалт</h1>
        @if(Auth::user()->hasPermission('add_articles'))
        <a href="{{ route('admin.articles.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
            + Шинэ мэдээ нэмэх
        </a>
        @endif
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Гарчиг</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Ангилал</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Зохиогч</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Төлөв</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Онцлох</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem;">
                        <div style="font-weight: 500; color: #2c3e50; margin-bottom: 0.25rem;">{{ Str::limit($article->title, 50) }}</div>
                        <div style="font-size: 0.875rem; color: #7f8c8d;">{{ $article->created_at->format('Y-m-d H:i') }}</div>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 12px; font-size: 0.875rem;">
                            {{ $article->category->name ?? 'Байхгүй' }}
                        </span>
                    </td>
                    <td style="padding: 1rem; color: #7f8c8d;">{{ $article->author->name ?? 'Тодорхойгүй' }}</td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($article->is_published)
                            <span style="padding: 0.25rem 0.75rem; background: #d4edda; color: #155724; border-radius: 12px; font-size: 0.875rem;">Нийтлэгдсэн</span>
                        @else
                            <span style="padding: 0.25rem 0.75rem; background: #fff3cd; color: #856404; border-radius: 12px; font-size: 0.875rem;">Ноорог</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($article->is_featured)
                            <span style="color: #f39c12; font-size: 1.25rem;">⭐</span>
                        @else
                            <span style="color: #dee2e6; font-size: 1.25rem;">☆</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="{{ route('article.show', $article->slug) }}" target="_blank" 
                               style="padding: 0.5rem 0.75rem; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Үзэх
                            </a>
                            @if(Auth::user()->hasPermission('edit_articles'))
                            <a href="{{ route('admin.articles.edit', $article->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Засах
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('delete_articles'))
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ мэдээг устгахдаа итгэлтэй байна уу?');" 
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
                        Мэдээ олдсонгүй. Эхний мэдээгээ нэмнэ үү!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 2rem;">
        {{ $articles->links() }}
    </div>
</div>
@endsection
