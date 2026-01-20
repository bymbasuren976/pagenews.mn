@extends('layouts.app')

@section('title', $category->name . ' - PageNews.mn')

@section('content')
<!-- Secondary Navigation for Children Categories -->
@if($parentCategory && $parentCategory->children->count() > 0)
<div style="background-color: #ffffff; border-bottom: 1px solid #e0e0e0;">
    <div style="max-width: 1280px; margin: 0 auto;">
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
@endif

<style>
    .secondary-nav {
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    
    .secondary-nav::-webkit-scrollbar {
        display: none;
    }
    
    .sub-nav-link:hover {
        color: {{ $category->color ?? '#bb1919' }} !important;
        border-bottom-color: {{ $category->color ?? '#bb1919' }} !important;
    }
    
    .sub-nav-link.active {
        color: {{ $category->color ?? '#bb1919' }} !important;
        border-bottom-color: {{ $category->color ?? '#bb1919' }} !important;
        font-weight: bold;
    }
    
    .news-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 1rem;
        font-family: ReithSans, Helvetica, Arial, sans-serif;
    }
    
    .news-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 4px solid {{ $category->color ?? '#bb1919' }};
    }
    
    .news-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: {{ $category->color ?? '#bb1919' }};
        margin: 0;
        font-family: ReithSerif, Georgia, serif;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    
    /* Top Section - BBC Style Grid */
    .news-top-section {
        display: grid;
        grid-template-columns: 240px 1fr 240px;
        gap: 1.25rem;
        margin-bottom: 2rem;
        align-items: start;
    }
    
    /* Left Column - LIVE Article */
    .news-left-live {
        position: relative;
    }
    
    .news-live-label {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        background: #bb1919;
        color: white;
        padding: 0.3rem 0.7rem;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        width: fit-content;
    }
    
    .news-live-dot {
        width: 8px;
        height: 8px;
        background: white;
        border-radius: 50%;
        animation: pulse 1.5s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
    
    .news-left-article {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .news-left-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
        margin-bottom: 0.5rem;
    }
    
    .news-left-title {
        font-size: 1.25rem;
        font-weight: bold;
        line-height: 1.3;
        margin-bottom: 0.5rem;
        font-family: ReithSerif, Georgia, serif;
        transition: color 0.2s;
    }
    
    .news-left-article:hover .news-left-title {
        color: #000000;
        text-decoration: underline;
    }
    
    .news-left-excerpt {
        font-size: 0.85rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    
    .news-left-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* Center Column - Large Featured Article */
    .news-center-article {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .news-center-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        margin-bottom: 0.75rem;
    }
    
    .news-center-title {
        font-size: 1.75rem;
        font-weight: bold;
        line-height: 1.15;
        margin-bottom: 0.5rem;
        font-family: ReithSerif, Georgia, serif;
        transition: color 0.2s;
    }
    
    .news-center-article:hover .news-center-title {
        color: #000000;
        text-decoration: underline;
    }
    
    .news-center-excerpt {
        font-size: 1.05rem;
        color: #3f3f42;
        line-height: 1.5;
    }
    
    .news-center-meta {
        font-size: 0.85rem;
        color: #6c6c6c;
        margin-top: 0.5rem;
    }
    
    /* Right Column - Single Article */
    .news-right-article {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .news-right-article:hover .news-right-title {
        color: #000000;
        text-decoration: underline;
    }
    
    .news-right-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
        margin-bottom: 0.5rem;
    }
    
    .news-right-title {
        font-size: 1rem;
        font-weight: bold;
        line-height: 1.25;
        margin-bottom: 0.4rem;
        font-family: ReithSerif, Georgia, serif;
        transition: color 0.2s;
    }
    
    .news-right-excerpt {
        font-size: 0.9rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    
    .news-right-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* Bottom Grid - 4 Column Layout */
    .news-bottom-section {
        border-top: 1px solid #e0e0e0;
        padding-top: 2rem;
        margin-top: 2rem;
    }
    
    .news-bottom-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    
    .news-bottom-article {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .news-bottom-article:hover .news-bottom-title {
        color: #000000;
        text-decoration: underline;
    }
    
    .news-bottom-image {
        width: 100%;
        height: 160px;
        object-fit: cover;
        margin-bottom: 0.5rem;
    }
    
    .news-bottom-title {
        font-size: 0.95rem;
        font-weight: bold;
        line-height: 1.25;
        margin-bottom: 0.4rem;
        font-family: ReithSerif, Georgia, serif;
        transition: color 0.2s;
    }
    
    .news-bottom-excerpt {
        font-size: 0.8rem;
        color: #3f3f42;
        line-height: 1.35;
        margin-bottom: 0.4rem;
    }
    
    .news-bottom-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* More Stories Section */
    .news-more-section {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #e0e0e0;
    }
    
    .news-more-title {
        font-size: 1.75rem;
        font-weight: bold;
        font-family: ReithSerif, Georgia, serif;
        margin-bottom: 1.5rem;
        color: #000000;
    }
    
    .news-more-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        
        .news-more-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .news-more-item {
        background: #ffffff;
        transition: transform 0.2s;
    }
    
    .news-more-item:hover {
        transform: translateY(-2px);
    }
    
    .news-more-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        margin-bottom: 0.75rem;
    }
    
    .news-more-content {
        padding: 0;
    }
    
    .news-more-category {
        margin-bottom: 0.5rem;
    }
    
    .news-more-item-title {
        font-size: 1rem;
        font-weight: bold;
        font-family: ReithSerif, Georgia, serif;
        line-height: 1.3;
        margin-bottom: 0.5rem;
        color: #000000;
        transition: color 0.2s;
    }
    
    .news-more-item:hover .news-more-item-title {
        color: {{ $category->color ?? '#bb1919' }};
    }
    
    .news-more-description {
        font-size: 0.85rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    
    .news-more-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* Pagination */
    .news-pagination {
        margin-top: 3rem;
        display: flex;
        justify-content: center;
    }
    
    @media (max-width: 1024px) {
        .news-top-section {
            grid-template-columns: 1fr 1fr;
        }
        
        .news-top-section > div:first-child {
            grid-column: span 2;
        }
        
        .news-bottom-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .news-title {
            font-size: 2rem;
        }
        
        .news-top-section {
            grid-template-columns: 1fr;
        }
        
        .news-center-image {
            height: 250px;
        }
        
        .news-center-title {
            font-size: 1.5rem;
        }
        }
        
        .news-more-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        
        .news-bottom-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
    }
    
    @media (max-width: 480px) {
        .news-bottom-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="news-container">
    <!-- Category Header -->
    <div class="news-header">
        <h1 class="news-title">{{ $category->name }}</h1>
    </div>
    
    @if($articles->count() >= 10)
        <!-- Top Section - 3 Column Layout -->
        <div class="news-top-section">
            <!-- Left Column - LIVE Article -->
            <div class="news-left-live">
                <div class="news-live-label">
                    <span class="news-live-dot"></span>
                    ШУУД
                </div>
                @if($articles->first())
                    <a href="{{ route('article.show', $articles->first()->slug) }}" class="news-left-article">
                        <h2 class="news-left-title">{{ $articles->first()->title }}</h2>
                        <p class="news-left-excerpt">{{ Str::limit($articles->first()->excerpt, 150) }}</p>
                        <div class="news-left-meta">
                            <span>{{ $articles->first()->published_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @endif
                
            </div>
            
            <!-- Center Column - Large Featured Article -->
            <div>
                @if($articles->count() > 0)
                    <a href="{{ route('article.show', $articles->first()->slug) }}" class="news-center-article">
                        @if($articles->first()->featured_image)
                            <img src="{{ asset('storage/' . $articles->first()->featured_image) }}" 
                                 alt="{{ $articles->first()->title }}" 
                                 class="news-center-image">
                        @endif
                    
                    </a>
                @endif
            </div>
            
            <!-- Right Column - Single Article -->
            <div>
                @if($articles->count() > 2)
                    <a href="{{ route('article.show', $articles->skip(2)->first()->slug) }}" class="news-right-article" style="display: block; text-decoration: none; color: inherit; padding-bottom: 1rem; border-bottom: 1px solid #e0e0e0; margin-bottom: 1rem;">
                        @if($articles->skip(2)->first()->featured_image)
                            <img src="{{ asset('storage/' . $articles->skip(2)->first()->featured_image) }}" 
                                 alt="{{ $articles->skip(2)->first()->title }}" 
                                 class="news-right-image">
                        @endif
                        <h3 class="news-right-title">{{ $articles->skip(2)->first()->title }}</h3>
                        <p class="news-right-excerpt">{{ Str::limit($articles->skip(2)->first()->excerpt, 120) }}</p>
                        <div class="news-right-meta">
                            <span>{{ $articles->skip(2)->first()->published_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @endif
                
              
            </div>
        </div>
    @endif
    
    <!-- Bottom Grid - 4 Column Layout -->
    <div class="news-bottom-section">
        <div class="news-bottom-grid">
            @foreach($articles->skip(6)->take(12) as $article)
                <article>
                    <a href="{{ route('article.show', $article->slug) }}" class="news-bottom-article">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                 alt="{{ $article->title }}" 
                                 class="news-bottom-image">
                        @endif
                        <h3 class="news-bottom-title">{{ $article->title }}</h3>
                        <p class="news-bottom-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="news-bottom-meta">
                            <span>{{ $article->published_at->diffForHumans() }}</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
    
    <!-- More Stories Section -->
    <div class="news-more-section">
        <h2 class="news-more-title">Бусад мэдээ</h2>
        <div class="news-more-grid">
            @foreach($articles->skip(18)->take(4) as $article)
                <article class="news-more-item">
                    <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit; display: block;">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" 
                                 alt="{{ $article->title }}" 
                                 class="news-more-image">
                        @endif
                        <div class="news-more-content">
                            <div class="news-more-category">
                                <span style="background-color: {{ $category->color ?? '#bb1919' }}; color: white; padding: 2px 8px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">
                                    {{ $article->category->name ?? $category->name }}
                                </span>
                            </div>
                            <h3 class="news-more-item-title">{{ $article->title }}</h3>
                            <p class="news-more-description">{{ Str::limit($article->excerpt, 150) }}</p>
                            <div class="news-more-meta">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="news-pagination">
        {{ $articles->links() }}
    </div>
</div>
@endsection
