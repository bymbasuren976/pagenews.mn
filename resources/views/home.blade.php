@extends('layouts.app')

@section('title', 'Нүүр - PageNews.mn')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Reith+Serif:wght@400;700&family=Reith+Sans:wght@400;500;700&display=swap');
    
    .bbc-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 1rem;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }
    .bbc-top-section {
        display: grid;
        grid-template-columns: 320px 1fr 340px;
        gap: 1rem;
        margin-bottom: 2rem;
        align-items: start;
    }
    /* Left Column - 2 Articles with Images */
    .bbc-left-articles {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        height: 100%;
    }
    .bbc-left-article {
        text-decoration: none;
        color: inherit;
        display: block;
        flex: 1;
    }
    .bbc-left-article:hover .bbc-left-title {
        color: #bb1919;
    }
    .bbc-left-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        margin-bottom: 0.75rem;
    }
    .bbc-left-title {
        font-size: 1.1rem;
        font-weight: bold;
        line-height: 1.3;
        margin-bottom: 0.5rem;
        font-family: Georgia, 'Times New Roman', serif;
        transition: color 0.2s;
    }
    .bbc-left-excerpt {
        font-size: 0.9rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    .bbc-left-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* Center Column - Large Featured Article */
    .bbc-center-article {
        position: relative;
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }
    .bbc-center-image {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }
    .bbc-live-label {
        position: absolute;
        top: 1rem;
        left: 1rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        background: #bb1919;
        color: white;
        padding: 0.3rem 0.7rem;
        font-size: 0.75rem;
        font-weight: bold;
        text-transform: uppercase;
        z-index: 10;
    }
    .bbc-live-dot {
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
    .bbc-center-content {
        padding: 1rem 0;
    }
    .bbc-center-title {
        font-size: 2rem;
        font-weight: bold;
        line-height: 1.2;
        margin-bottom: 0.75rem;
        font-family: Georgia, 'Times New Roman', serif;
    }
    .bbc-center-article:hover .bbc-center-title {
        color: #bb1919;
    }
    .bbc-center-excerpt {
        font-size: 1rem;
        color: #3f3f42;
        line-height: 1.5;
        margin-bottom: 0.5rem;
    }
    .bbc-related-links {
        margin-top: 1rem;
        padding-top: 1rem;
    }
    .bbc-related-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .bbc-related-links li {
        padding: 0.5rem 0;
        padding-left: 1.2rem;
        position: relative;
    }
    .bbc-related-links li:before {
        content: '•';
        position: absolute;
        left: 0;
        font-size: 1.2rem;
        color: #3f3f42;
    }
    .bbc-related-links a {
        text-decoration: none;
        color: #3f3f42;
        font-size: 0.95rem;
        line-height: 1.4;
        font-weight: 500;
        transition: color 0.2s;
    }
    .bbc-related-links a:hover {
        color: #bb1919;
        text-decoration: underline;
    }
    
    /* Right Column - Text Only Articles */
    .bbc-right-articles {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .bbc-right-article {
        text-decoration: none;
        color: inherit;
        padding: 0.75rem 0;
        border-bottom: 1px solid #d8d8d8;
        display: block;
        flex: 1 1px solid #d8d8d8;
        display: block;
    }
    .bbc-right-article:first-child {
        padding-top: 0;
    }
    .bbc-right-article:hover .bbc-right-title {
        color: #bb1919;
    }
    .bbc-right-title {
        font-size: 1.1rem;
        font-weight: bold;
        line-height: 1.3;
        margin-bottom: 0.5rem;
        font-family: Georgia, 'Times New Roman', serif;
        transition: color 0.2s;
    }
    .bbc-right-excerpt {
        font-size: 0.9rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    .bbc-right-meta {
        font-size: 0.75rem;
        color: #6c6c6c;
    }
    
    /* Bottom Grid */
    .bbc-bottom-section {
        border-top: 2px solid #000000;
        padding-top: 2rem;
        margin-top: 2rem;
        margin-bottom: 3rem;
    }
    .bbc-bottom-heading {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
        font-family: Georgia, 'Times New Roman', serif;
        color: #000000;
    }
    .bbc-bottom-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
    }
    
    /* Audio Section - BBC Recommended Audio Style */
    .bbc-audio-section {
        border-top: 1px solid #e0e0e0;
        padding-top: 24px;
        margin-top: 40px;
        position: relative;
    }
    
    .bbc-audio-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .bbc-audio-heading {
        font-size: 20px;
        font-weight: 700;
        color: #000000;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .bbc-audio-heading svg {
        width: 12px;
        height: 12px;
        fill: #000000;
    }
    
    .bbc-audio-nav {
        display: flex;
        gap: 12px;
    }
    
    .bbc-audio-nav-btn {
        width: 40px;
        height: 40px;
        border: 1px solid #e0e0e0;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .bbc-audio-nav-btn:hover {
        background: #f0f0f0;
    }
    
    .bbc-audio-nav-btn svg {
        width: 16px;
        height: 16px;
        fill: #000000;
    }
    
    .bbc-audio-container {
        position: relative;
        overflow: hidden;
    }
    
    .bbc-audio-grid {
        display: flex;
        gap: 16px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding-bottom: 8px;
    }
    
    .bbc-audio-grid::-webkit-scrollbar {
        display: none;
    }
    
    .bbc-audio-article {
        min-width: 260px;
        max-width: 260px;
        text-decoration: none;
        color: inherit;
        display: block;
        flex-shrink: 0;
    }
    
    .bbc-audio-article:hover .bbc-audio-title {
        text-decoration: underline;
    }
    
    .bbc-audio-image-wrapper {
        position: relative;
        width: 100%;
        height: 146px;
        margin-bottom: 12px;
        overflow: hidden;
        background: #f0f0f0;
    }
    
    .bbc-audio-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .bbc-audio-logo {
        position: absolute;
        top: 8px;
        right: 8px;
        background: #000000;
        color: #ffffff;
        padding: 2px 6px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }
    
    .bbc-audio-icon {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    
    .bbc-audio-icon svg {
        width: 14px;
        height: 14px;
        fill: white;
    }
    
    .bbc-audio-category {
        font-size: 11px;
        color: #6c6c6c;
        margin-bottom: 4px;
        font-weight: 500;
    }
    
    .bbc-audio-title {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 8px;
        color: #000000;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    
    .bbc-audio-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: #6c6c6c;
    }
    
    .bbc-audio-save {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border: 1px solid #e0e0e0;
        background: #ffffff;
        font-size: 11px;
        color: #000000;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s;
        position: relative;
    }
    
    .bbc-audio-save:hover {
        background: #f0f0f0;
    }
    
    .bbc-audio-save svg {
        width: 12px;
        height: 12px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
    }
    
    .bbc-audio-duration {
        color: #6c6c6c;
    }
    
    .share-dropdown {
        display: none;
        position: absolute;
        bottom: 100%;
        left: 0;
        margin-bottom: 8px;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 4px;
        z-index: 1000;
        min-width: 200px;
        border-radius: 4px;
    }
    
    .share-dropdown.active {
        display: block;
    }
    
    .share-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #000000;
        text-decoration: none;
        transition: all 0.2s;
        font-size: 14px;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .share-option:hover {
        background: #f7f7f7;
    }
    
    .share-option svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
        flex-shrink: 0;
    }
    
    .share-option.facebook { color: #1877f2; }
    .share-option.twitter { color: #1da1f2; }
    .share-option.link { color: #2d2d2d; }
    .share-option.facebook:hover { background: #e7f3ff; }
    .share-option.twitter:hover { background: #e8f5fe; }
    .share-option.link:hover { background: #f0f0f0; }
    .bbc-bottom-article {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .bbc-bottom-article:hover .bbc-bottom-title {
        color: #bb1919;
    }
    .bbc-bottom-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        margin-bottom: 0.75rem;
    }
    .bbc-bottom-title {
        font-size: 1.15rem;
        font-weight: bold;
        line-height: 1.3;
        margin-bottom: 0.5rem;
        font-family: Georgia, 'Times New Roman', serif;
        transition: color 0.2s;
    }
    .bbc-bottom-excerpt {
        font-size: 0.9rem;
        color: #3f3f42;
        line-height: 1.4;
        margin-bottom: 0.5rem;
    }
    .bbc-bottom-meta {
        font-size: 0.8rem;
        color: #6c6c6c;
    }
    
    @media (max-width: 1024px) {
        .bbc-top-section {
            grid-template-columns: 1fr;
        }
        .bbc-bottom-grid {
            grid-template-columns: 1fr;
        }
        .bbc-audio-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .bbc-bottom-grid {
            grid-template-columns: 1fr;
        }
        .bbc-audio-grid {
            grid-template-columns: 1fr;
        }
        .bbc-center-image {
            height: 250px;
        }
        .bbc-center-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="bbc-container">
    @if($featuredArticles->count() >= 7)
        <div class="bbc-top-section">
            <!-- Left Column - 2 Articles with Images -->
            <div class="bbc-left-articles">
                @foreach($featuredArticles->take(2) as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="bbc-left-article">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="bbc-left-image">
                        @endif
                        <h2 class="bbc-left-title">{{ $article->title }}</h2>
                        <p class="bbc-left-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="bbc-left-meta">
                            <span>{{ $article->published_at->diffForHumans() }}</span>
                            @if($article->category)
                                <span> | {{ $article->category->name }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Center Column - Large Featured Article with LIVE badge -->
            <div>
                <a href="{{ route('article.show', $featuredArticles[2]->slug) }}" class="bbc-center-article">
                    <div class="bbc-live-label">
                        <span class="bbc-live-dot"></span>
                        ШУУД
                    </div>
                    @if($featuredArticles[2]->featured_image)
                        <img src="{{ asset('storage/' . $featuredArticles[2]->featured_image) }}" alt="{{ $featuredArticles[2]->title }}" class="bbc-center-image">
                    @endif
                    <div class="bbc-center-content">
                        <h1 class="bbc-center-title">{{ $featuredArticles[2]->title }}</h1>
                        <p class="bbc-center-excerpt">{{ Str::limit($featuredArticles[2]->excerpt, 200) }}</p>
                    </div>
                </a>
                
                <!-- Related Links Below Main Article -->
                <div class="bbc-related-links">
                    <ul>
                        @foreach($latestArticles->skip(7)->take(2) as $relatedArticle)
                            <li>
                                <a href="{{ route('article.show', $relatedArticle->slug) }}">{{ $relatedArticle->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Right Column - Text Only Articles -->
            <div class="bbc-right-articles">
                @foreach($featuredArticles->skip(3)->take(6) as $article)
                    <a href="{{ route('article.show', $article->slug) }}" class="bbc-right-article">
                        <h3 class="bbc-right-title">{{ $article->title }}</h3>
                        <p class="bbc-right-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="bbc-right-meta">
                            <span>{{ $article->published_at->diffForHumans() }}</span>
                            @if($article->category)
                                <span> | {{ $article->category->name }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Bottom News Grid -->
    <div class="bbc-bottom-section">
        <h2 class="bbc-bottom-heading">Зөвхөн PageNews.mn-аас</h2>
        <div class="bbc-bottom-grid">
            @foreach($latestArticles->skip(5)->take(2) as $article)
                <article>
                    <a href="{{ route('article.show', $article->slug) }}" class="bbc-bottom-article">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="bbc-bottom-image">
                        @endif
                        <h3 class="bbc-bottom-title">{{ $article->title }}</h3>
                        <p class="bbc-bottom-excerpt">{{ Str::limit($article->excerpt, 120) }}</p>
                        <div class="bbc-bottom-meta">
                            <span>{{ $article->published_at->diffForHumans() }}</span>
                            @if($article->category)
                                <span> | {{ $article->category->name }}</span>
                            @endif
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </div>

    <!-- Recommended Audio Section -->
    <div class="bbc-audio-section">
        <div class="bbc-audio-header">
            <h2 class="bbc-audio-heading">
                Recommended Audio
                <svg viewBox="0 0 12 12">
                    <polygon points="3,3 9,6 3,9"/>
                </svg>
            </h2>
            <div class="bbc-audio-nav">
                <button class="bbc-audio-nav-btn" onclick="scrollAudio('left')">
                    <svg viewBox="0 0 16 16">
                        <path d="M10 2L4 8l6 6"/>
                    </svg>
                </button>
                <button class="bbc-audio-nav-btn" onclick="scrollAudio('right')">
                    <svg viewBox="0 0 16 16">
                        <path d="M6 2l6 6-6 6"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="bbc-audio-container">
            <div class="bbc-audio-grid" id="audioGrid">
                @foreach($latestArticles->skip(11)->take(8) as $article)
                    <article class="bbc-audio-article">
                        <a href="{{ route('article.show', $article->slug) }}" style="text-decoration: none; color: inherit;">
                            <div class="bbc-audio-image-wrapper">
                                @if($article->featured_image)
                                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="bbc-audio-image">
                                @endif
                                <div class="bbc-audio-logo">PageNews</div>
                                <div class="bbc-audio-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="bbc-audio-category">
                                @if($article->category)
                                    {{ $article->category->name }}
                                @else
                                    The Global Story
                                @endif
                            </div>
                            
                            <h3 class="bbc-audio-title">{{ Str::limit($article->title, 60) }}</h3>
                            
                            <div class="bbc-audio-meta">
                                <div class="bbc-audio-save" onclick="toggleShare(event, this)">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <circle cx="8" cy="8" r="7"/>
                                        <path d="M8 5v6M5 8h6"/>
                                    </svg>
                                    Хуваалцах
                                    <div class="share-dropdown">
                                        <a href="#" class="share-option facebook" onclick="shareOnFacebook('{{ route('article.show', $article->slug) }}', '{{ addslashes($article->title) }}'); return false;">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                            Facebook
                                        </a>
                                        <a href="#" class="share-option twitter" onclick="shareOnTwitter('{{ route('article.show', $article->slug) }}', '{{ addslashes($article->title) }}'); return false;">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                            </svg>
                                            Twitter
                                        </a>
                                        <a href="#" class="share-option link" onclick="copyLink('{{ route('article.show', $article->slug) }}'); return false;">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                                            </svg>
                                            Линк хуулах
                                        </a>
                                    </div>
                                </div>
                                <span class="bbc-audio-duration">{{ rand(10, 60) }} mins</span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
    
    <script>
        function scrollAudio(direction) {
            const grid = document.getElementById('audioGrid');
            const scrollAmount = 276; // card width + gap
            
            if (direction === 'left') {
                grid.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                grid.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
        
        function toggleShare(event, element) {
            event.preventDefault();
            event.stopPropagation();
            
            // Close all other dropdowns
            document.querySelectorAll('.share-dropdown').forEach(dropdown => {
                if (dropdown !== element.querySelector('.share-dropdown')) {
                    dropdown.classList.remove('active');
                }
            });
            
            // Toggle current dropdown
            const dropdown = element.querySelector('.share-dropdown');
            dropdown.classList.toggle('active');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.bbc-audio-save')) {
                document.querySelectorAll('.share-dropdown').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        });
        
        function shareOnFacebook(url, title) {
            const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
            window.open(shareUrl, '_blank', 'width=600,height=400');
        }
        
        function shareOnTwitter(url, title) {
            const shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
            window.open(shareUrl, '_blank', 'width=600,height=400');
        }
        
        function copyLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                // Create a temporary notification
                const notification = document.createElement('div');
                notification.textContent = '✓ Линк хуулагдлаа!';
                notification.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #000; color: #fff; padding: 12px 20px; border-radius: 4px; z-index: 9999; font-size: 14px;';
                document.body.appendChild(notification);
                setTimeout(() => notification.remove(), 2000);
            }).catch(err => {
                alert('Линк хуулахад алдаа гарлаа');
                console.error('Линк хуулахад алдаа гарлаа:', err);
            });
        }
    </script>
</div>
@endsection
