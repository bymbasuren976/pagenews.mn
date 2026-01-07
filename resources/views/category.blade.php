@extends('layouts.app')

@section('title', $category->name . ' - BBC Style News')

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
    
    @media (max-width: 768px) {
        .secondary-nav {
            justify-content: flex-start !important;
            padding: 0 10px !important;
        }
        
        .sub-nav-link {
            font-size: 12px !important;
            padding: 10px 14px !important;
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
