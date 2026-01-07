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
    
    /* BBC Culture/Magazine Style */
    .magazine-header {
        background: #ffffff;
        color: #1f1f1f;
        padding: 24px 0;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .magazine-header h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .magazine-featured-article {
        background: white;
        margin: 24px auto;
        max-width: 1280px;
        padding: 0 16px;
    }
    
    .magazine-featured-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        margin-bottom: 16px;
    }
    
    .magazine-featured-content {
        max-width: 800px;
    }
    
    .magazine-featured-title {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0 0 16px 0;
        color: #1f1f1f;
        font-family: Georgia, serif;
    }
    
    .magazine-featured-excerpt {
        font-size: 16px;
        color: #545454;
        line-height: 1.6;
        margin: 0 0 16px 0;
    }
    
    .magazine-articles-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin: 24px auto;
        max-width: 1280px;
        padding: 0 16px;
    }
    
    .magazine-article-card {
        background: white;
        transition: box-shadow 0.2s ease;
    }
    
    .magazine-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .magazine-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
    }
    
    .magazine-article-content {
        padding: 12px 0;
    }
    
    .magazine-article-title {
        font-size: 18px;
        font-weight: 600;
        line-height: 1.3;
        margin: 0 0 8px 0;
        color: #1f1f1f;
        font-family: Georgia, serif;
    }
    
    .magazine-article-meta {
        font-size: 13px;
        color: #6c6c6c;
    }
    
    @media (max-width: 1024px) {
        .magazine-articles-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .magazine-featured-title {
            font-size: 2rem;
        }
    }
    
    @media (max-width: 768px) {
        .magazine-articles-grid {
            grid-template-columns: 1fr;
        }
        
        .magazine-header h1 {
            font-size: 2rem;
        }
        
        .magazine-featured-title {
            font-size: 1.5rem;
        }
        
        .magazine-featured-image {
            height: 300px;
        }
    }
</style>
@endif

<!-- Magazine Category Header -->
<div class="magazine-header">
    <h1>{{ $category->name }}</h1>
</div>

<div>
    @if($articles->isNotEmpty())
        <!-- Featured Article (First Article) -->
        @php $featuredArticle = $articles->first(); @endphp
        <article class="magazine-featured-article">
            <a href="{{ route('article.show', $featuredArticle->slug) }}" style="text-decoration: none; color: inherit;">
                @if($featuredArticle->featured_image)
                    <img src="{{ asset('storage/' . $featuredArticle->featured_image) }}" alt="{{ $featuredArticle->title }}" class="magazine-featured-image">
                @else
                    <div class="magazine-featured-image" style="background: linear-gradient(135deg, #e74c3c 0%, #8e44ad 100%);"></div>
                @endif
                <div class="magazine-featured-content">
                    <h2 class="magazine-featured-title">{{ $featuredArticle->title }}</h2>
                    <p class="magazine-featured-excerpt">{{ Str::limit($featuredArticle->excerpt, 200) }}</p>
                    <div style="font-size: 13px; color: #6c6c6c;">
                        <span>{{ $featuredArticle->published_at->diffForHumans() }}</span>
                    </div>
                </div>
            </a>
        </article>

        <!-- Other Articles Grid -->
        @if($articles->count() > 1)
        <div class="magazine-articles-grid">
            @foreach($articles->skip(1) as $article)
                <article class="magazine-article-card">
                    <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="magazine-article-image">
                        @else
                            <div class="magazine-article-image" style="background: linear-gradient(135deg, #e74c3c 0%, #8e44ad 100%);"></div>
                        @endif
                        <div class="magazine-article-content">
                            <h3 class="magazine-article-title">{{ $article->title }}</h3>
                            <div class="magazine-article-meta">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        @endif
    @endif

    <div style="margin-top: 3rem;">
        {{ $articles->links() }}
    </div>
</div>
@endsection
