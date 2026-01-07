@extends('layouts.app')

@section('title', $category->name . ' - PageNews.mn')

@section('content')
<!-- Secondary Navigation for Children Categories -->
@if($parentCategory && $parentCategory->children->count() > 0)
<div style="background-color: #ffffff; border-bottom: 1px solid #e0e0e0;">
    <div class="container">
        <nav class="secondary-nav" style="display: flex; gap: 0; padding: 0; justify-content: center; flex-wrap: wrap; overflow-x: auto;">
            @foreach($parentCategory->children as $child)
                <a href="{{ route('category.show', $child->slug) }}" 
                   class="sub-nav-link {{ $category->id == $child->id ? 'active' : '' }}"
                   style="color: #000000; font-size: 11px; padding: 8px 12px; text-decoration: none; border-bottom: 3px solid transparent; transition: all 0.2s; display: inline-block; white-space: nowrap;">
                    {{ $child->name }}
                </a>
            @endforeach
        </nav>
    </div>
</div>

<style>
    .secondary-nav {
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    
    .secondary-nav::-webkit-scrollbar {
        display: none;
    }
    
    /* BBC Grid Style - Clean & Minimal */
    .grid-header {
        background: #ffffff;
        color: #1f1f1f;
        padding: 24px 0;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .grid-header h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .grid-articles {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin: 24px auto;
        max-width: 1280px;
        padding: 0 16px;
    }
    
    .grid-article-card {
        background: white;
        transition: box-shadow 0.2s ease;
    }
    
    .grid-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .grid-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
    }
    
    .grid-article-content {
        padding: 12px 0;
    }
    
    .grid-article-title {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        margin: 0 0 8px 0;
        color: #1f1f1f;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .grid-article-meta {
        font-size: 12px;
        color: #6c6c6c;
    }
    
    @media (max-width: 1200px) {
        .grid-articles {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .grid-articles {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .grid-header h1 {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .grid-articles {
            grid-template-columns: 1fr;
        }
    }
</style>
@endif

<!-- Grid Category Header -->
<div class="grid-header">
    <h1>{{ $category->name }}</h1>
</div>

<div>
    <!-- Grid Articles -->
    <div class="grid-articles">
        @foreach($articles as $article)
            <article class="grid-article-card">
                <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="grid-article-image">
                    @else
                        <div class="grid-article-image" style="background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);"></div>
                    @endif
                    <div class="grid-article-content">
                        <h3 class="grid-article-title">{{ $article->title }}</h3>
                        <div class="grid-article-meta">
                            <span>{{ $article->published_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            </article>
        @endforeach
    </div>

    <div style="margin-top: 3rem;">
        {{ $articles->links() }}
    </div>
</div>
@endsection
