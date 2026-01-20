@extends('layouts.app')

@section('title', '#' . $tag->name . ' - Мэдээ')

@section('content')
<style>
    .tag-header {
        padding: 2rem 0 1rem 0;
        border-bottom: 1px solid #e0e0e0;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .tag-header h1 {
        font-size: 2.5rem;
        margin: 0 0 0.5rem 0;
        font-weight: 700;
        color: #2c3e50;
        font-family: Georgia, serif;
    }
    
    .tag-header p {
        font-size: 1rem;
        margin: 0;
        color: #7f8c8d;
    }
    
    .tag-articles-list {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .tag-article-item {
        display: flex;
        gap: 2rem;
        padding: 2rem 0;
        border-bottom: 1px solid #e0e0e0;
        text-decoration: none;
        color: inherit;
        transition: opacity 0.2s;
    }
    
    .tag-article-item:hover {
        opacity: 0.8;
    }
    
    .tag-article-content {
        flex: 1;
    }
    
    .tag-article-date {
        font-size: 0.875rem;
        color: #7f8c8d;
        margin-bottom: 0.5rem;
    }
    
    .tag-article-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #000000;
        margin: 0.5rem 0 1rem 0;
        line-height: 1.15;
        font-family: Georgia, serif;
        letter-spacing: -0.02em;
    }
    
    .tag-article-excerpt {
        color: #555;
        font-size: 1rem;
        line-height: 1.6;
        margin: 0;
    }
    
    .tag-article-image {
        width: 300px;
        height: 200px;
        object-fit: cover;
        flex-shrink: 0;
    }
    
    .tag-article-image-placeholder {
        width: 300px;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        flex-shrink: 0;
    }
    
    .tag-pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin: 3rem 0;
        padding-top: 2rem;
        border-top: 1px solid #e0e0e0;
    }
    
    .tag-pagination a,
    .tag-pagination span {
        padding: 0.5rem 1rem;
        border: 1px solid #dee2e6;
        text-decoration: none;
        color: #2c3e50;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    
    .tag-pagination a:hover {
        background: #2c3e50;
        color: white;
        border-color: #2c3e50;
    }
    
    .tag-pagination .active {
        background: #2c3e50;
        color: white;
        border-color: #2c3e50;
        font-weight: 600;
    }
    
    .tag-empty {
        text-align: center;
        padding: 4rem 0;
        color: #7f8c8d;
    }
    
    @media (max-width: 768px) {
        .tag-article-item {
            flex-direction: column-reverse;
            gap: 1rem;
        }
        
        .tag-article-image,
        .tag-article-image-placeholder {
            width: 100%;
            height: 250px;
        }
        
        .tag-article-title {
            font-size: 1.5rem;
        }
        
        .tag-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="bbc-container">
    <!-- Tag Header -->
    <div class="tag-header">
        <h1>#{{ $tag->name }}</h1>
        <p>{{ $articles->total() }} мэдээ</p>
    </div>

    @if($articles->isEmpty())
        <div class="tag-empty">
            <i class="fas fa-tag" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p style="font-size: 1.25rem; margin: 0;">Энэ таг ашигласан мэдээ одоогоор байхгүй байна.</p>
        </div>
    @else
        <!-- Articles List -->
        <div class="tag-articles-list">
            @foreach($articles as $article)
                <a href="{{ route('article.show', $article->slug) }}" class="tag-article-item">
                    <div class="tag-article-content">
                        <div class="tag-article-date">
                            @php
                                $diff = $article->published_at->diffInHours(now());
                                if ($diff < 24) {
                                    echo $diff . ' hrs ago';
                                } else {
                                    echo $article->published_at->format('d M Y');
                                }
                            @endphp
                        </div>
                        <h2 class="tag-article-title">{{ $article->title }}</h2>
                        <p class="tag-article-excerpt">{{ Str::limit($article->excerpt, 150) }}</p>
                    </div>
                    @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="tag-article-image">
                    @else
                        <div class="tag-article-image-placeholder"></div>
                    @endif
                </a>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($articles->hasPages())
        <div class="tag-pagination">
            {{-- Previous Page Link --}}
            @if ($articles->onFirstPage())
                <span style="opacity: 0.5; cursor: not-allowed;">← Өмнөх</span>
            @else
                <a href="{{ $articles->previousPageUrl() }}">← Өмнөх</a>
            @endif

            {{-- Pagination Elements --}}
            @foreach(range(1, $articles->lastPage()) as $page)
                @if($page == $articles->currentPage())
                    <span class="active">{{ $page }}</span>
                @elseif($page == 1 || $page == $articles->lastPage() || ($page >= $articles->currentPage() - 2 && $page <= $articles->currentPage() + 2))
                    <a href="{{ $articles->url($page) }}">{{ $page }}</a>
                @elseif($page == $articles->currentPage() - 3 || $page == $articles->currentPage() + 3)
                    <span>...</span>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}">Дараах →</a>
            @else
                <span style="opacity: 0.5; cursor: not-allowed;">Дараах →</span>
            @endif
        </div>
        @endif
    @endif
</div>
@endsection
