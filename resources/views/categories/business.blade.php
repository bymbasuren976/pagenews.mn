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
    
    /* BBC Business Style Professional Design */
    .business-header {
        background: #ffffff;
        color: #1f1f1f;
        padding: 24px 0;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .business-header h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .business-articles-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 24px;
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 16px;
    }
    
    .business-article-card {
        background: white;
        transition: box-shadow 0.2s ease;
    }
    
    .business-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .business-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
    }
    
    .business-article-content {
        padding: 12px 0;
    }
    
    .business-article-category {
        color: {{ $category->color ?? '#bb1919' }};
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    
    .business-article-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
        margin: 0 0 8px 0;
        color: #1f1f1f;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .business-article-excerpt {
        color: #545454;
        font-size: 14px;
        line-height: 1.5;
        margin: 0 0 8px 0;
    }
    
    .business-article-meta {
        font-size: 13px;
        color: #6c6c6c;
    }
    
    @media (max-width: 768px) {
        .business-articles-grid {
            grid-template-columns: 1fr;
        }
        
        .business-header h1 {
            font-size: 1.75rem;
        }
        
        .business-article-title {
            font-size: 1.25rem;
        }
    }
</style>
@endif

<!-- Business Category Header -->
<div class="business-header">
    <h1>{{ $category->name }}</h1>
</div>

<div>
    <!-- Business Articles Grid -->
    <div class="business-articles-grid">
        @foreach($articles as $article)
            <article class="business-article-card">
                <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="business-article-image">
                    @else
                        <div class="business-article-image" style="background: linear-gradient(135deg, #16a085 0%, #138d75 100%);"></div>
                    @endif
                    <div class="business-article-content">
                        <div class="business-article-category">{{ $category->name }}</div>
                        <h3 class="business-article-title">{{ $article->title }}</h3>
                        <p class="business-article-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="business-article-meta">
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
