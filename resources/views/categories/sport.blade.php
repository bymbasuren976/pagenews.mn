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
    
    /* BBC Sport Style Design */
    .sport-header {
        background: #ffffff;
        color: #1f1f1f;
        padding: 24px 0;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .sport-header h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .sport-articles-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-top: 24px;
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 16px;
    }
    
    .sport-article-card {
        background: white;
        transition: box-shadow 0.2s ease;
    }
    
    .sport-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .sport-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
    }
    
    .sport-article-content {
        padding: 12px 0;
    }
    
    .sport-article-title {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.3;
        margin: 0 0 8px 0;
        color: #1f1f1f;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .sport-article-title:hover {
        color: #5a5a5a;
    }
    
    @media (max-width: 1024px) {
        .sport-articles-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .sport-articles-grid {
            grid-template-columns: 1fr;
        }
        
        .sport-header h1 {
            font-size: 2rem;
        }
    }
</style>
@endif

<!-- Sport Category Header -->
<div class="sport-header">
    <h1>{{ $category->name }}</h1>
</div>

<div>
    <!-- Sport Articles Grid -->
    <div class="sport-articles-grid">
        @foreach($articles as $article)
            <article class="sport-article-card">
                <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="sport-article-image">
                    @else
                        <div class="sport-article-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
                    @endif
                    <div class="sport-article-content">
                        <h3 class="sport-article-title">{{ $article->title }}</h3>
                        <p style="font-size: 14px; color: #545454; line-height: 1.5; margin: 0 0 8px 0;">{{ Str::limit($article->excerpt, 80) }}</p>
                        <div style="font-size: 13px; color: #6c6c6c;">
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
