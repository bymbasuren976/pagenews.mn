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
    
    /* BBC Health Style */
    .health-header {
        background: #ffffff;
        color: #1f1f1f;
        padding: 24px 0;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
        text-align: center;
    }
    
    .health-header h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
    }
    
    .health-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    
    /* Featured Article - Large */
    .health-featured {
        margin-bottom: 32px;
    }
    
    .health-featured-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        margin-bottom: 16px;
    }
    
    .health-featured-title {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0 0 12px 0;
        color: #1f1f1f;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .health-featured-excerpt {
        font-size: 18px;
        color: #545454;
        line-height: 1.5;
        margin: 0 0 12px 0;
        max-width: 800px;
    }
    
    /* Grid Layout */
    .health-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    
    .health-article-card {
        background: white;
        transition: box-shadow 0.2s ease;
    }
    
    .health-article-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .health-article-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
        margin-bottom: 12px;
    }
    
    .health-article-tag {
        display: inline-block;
        background: {{ $category->color ?? '#bb1919' }};
        color: white;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    
    .health-article-title {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
        margin: 0 0 8px 0;
        color: #1f1f1f;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .health-article-excerpt {
        font-size: 14px;
        color: #545454;
        line-height: 1.5;
        margin: 0 0 8px 0;
    }
    
    .health-article-meta {
        font-size: 13px;
        color: #6c6c6c;
    }
    
    /* Section Header */
    .health-section-header {
        font-size: 24px;
        font-weight: 700;
        color: #1f1f1f;
        margin: 32px 0 16px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e0e0e0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    @media (max-width: 1024px) {
        .health-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .health-featured-title {
            font-size: 28px;
        }
        
        .health-featured-excerpt {
            font-size: 16px;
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
        
        .health-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        
        .health-header h1 {
            font-size: 28px;
        }
        
        .health-featured-title {
            font-size: 24px;
        }
        
        .health-featured-excerpt {
            font-size: 14px;
        }
        
        .health-article-title {
            font-size: 18px;
        }
    }
</style>
@endif

<!-- Health Category Header -->
<div class="health-header">
    <h1>{{ $category->name }}</h1>
</div>

<div class="health-container">
    @if($articles->isNotEmpty())
        <!-- Featured Article -->
        @php $featuredArticle = $articles->first(); @endphp
        <article class="health-featured">
            <a href="{{ route('article.show', $featuredArticle->slug) }}" style="text-decoration: none; color: inherit;">
                @if($featuredArticle->featured_image)
                    <img src="{{ asset('storage/' . $featuredArticle->featured_image) }}" alt="{{ $featuredArticle->title }}" class="health-featured-image">
                @else
                    <div class="health-featured-image" style="background: linear-gradient(135deg, #f5f5f5 0%, #e5e5e5 100%);"></div>
                @endif
                <div>
                    <span class="health-article-tag">Онцлох мэдээ</span>
                    <h2 class="health-featured-title">{{ $featuredArticle->title }}</h2>
                    <p class="health-featured-excerpt">{{ Str::limit($featuredArticle->excerpt, 200) }}</p>
                    <div class="health-article-meta">
                        <span>{{ $featuredArticle->published_at->diffForHumans() }}</span>
                    </div>
                </div>
            </a>
        </article>

        <!-- Other Articles -->
        @if($articles->count() > 1)
        <h2 class="health-section-header">Бусад мэдээ</h2>
        <div class="health-grid">
            @foreach($articles->skip(1) as $article)
                <article class="health-article-card">
                    <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="health-article-image">
                        @else
                            <div class="health-article-image" style="background: linear-gradient(135deg, #f5f5f5 0%, #e5e5e5 100%);"></div>
                        @endif
                        <div>
                            <h3 class="health-article-title">{{ $article->title }}</h3>
                            <p class="health-article-excerpt">{{ Str::limit($article->excerpt, 120) }}</p>
                            <div class="health-article-meta">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        @endif
    @endif

    <div style="margin-top: 32px;">
        {{ $articles->links() }}
    </div>
</div>
@endsection
