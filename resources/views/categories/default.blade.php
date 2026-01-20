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
    
    /* BBC News Style Layout */
    .bbc-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 16px;
    }
    
    .bbc-category-header {
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .bbc-category-title {
        font-size: 40px;
        font-weight: 700;
        color: #1f1f1f;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .bbc-articles-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    
    .bbc-article-card {
        background: #ffffff;
        transition: box-shadow 0.2s ease;
    }
    
    .bbc-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .bbc-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        display: block;
    }
    
    .bbc-article-content {
        padding: 12px 0;
    }
    
    .bbc-article-title {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.3;
        color: #1f1f1f;
        margin: 0 0 8px 0;
        text-decoration: none;
        display: block;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .bbc-article-title:hover {
        color: #000000;
        text-decoration: underline;
    }
    
    .bbc-article-excerpt {
        font-size: 14px;
        color: #545454;
        line-height: 1.5;
        margin: 0;
    }
    
    .bbc-article-meta {
        font-size: 13px;
        color: #6c6c6c;
        margin-top: 8px;
    }
    
    @media (max-width: 1024px) {
        .bbc-articles-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .secondary-nav {
            justify-content: flex-start !important;
            padding: 0 10px !important;
        }
        
        .sub-nav-link {
            font-size: 12px !important;
            padding: 10px 14px !important;
        }
        
        .bbc-articles-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .bbc-category-title {
            font-size: 24px;
        }
    }
    
    @media (max-width: 480px) {
        .bbc-articles-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endif

<div class="container">
    <div class="category-header">
        <h1>{{ $category->name }}</h1>
        @if($category->description)
            <p class="category-description">{{ $category->description }}</p>
        @endif
    </div>

    <div class="articles-grid">
        @foreach($articles as $article)
            <article class="article-card">
                <a href="{{ route('article.show', $article->slug) }}">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="article-image">
                    @else
                        <div class="placeholder-image"></div>
                    @endif
                    <div class="article-content">
                        <h3 class="article-title">{{ $article->title }}</h3>
                        <p class="article-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="article-meta">
                            <span class="article-time">{{ $article->published_at->diffForHumans() }}</span>
                            <span class="separator">•</span>
                            <span class="author">{{ $article->author->name }}</span>
                        </div>
                    </div>
                </a>
            </article>
        @endforeach
    </div>

    <div class="pagination">
        {{ $articles->links() }}
    </div>
</div>
@endsection
