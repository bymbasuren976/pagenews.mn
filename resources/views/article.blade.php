@extends('layouts.app')

@section('title', $article->title . ' - News.mn Style')

@section('content')
<style>
    /* Modern News.mn Article Layout */
    .newsmnstyle-layout {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 35px;
        padding: 30px 20px;
        background: #f8f9fa;
    }
    
    /* Main Article Content */
    .newsmnstyle-article {
        background: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .newsmnstyle-breadcrumb {
        font-size: 11px;
        color: #999;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }
    
    .newsmnstyle-breadcrumb a {
        color: #666;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .newsmnstyle-breadcrumb a:hover {
        color: #e31e24;
    }
    
    .newsmnstyle-breadcrumb span {
        color: #ddd;
        margin: 0 8px;
    }
    
    .newsmnstyle-article-header {
        margin-bottom: 30px;
        padding-bottom: 25px;
        border-bottom: 3px solid #f0f0f0;
    }
    
    .newsmnstyle-article-title {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.25;
        color: #1a1a1a;
        margin: 0 0 20px 0;
        letter-spacing: -0.5px;
    }
    
    .newsmnstyle-article-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        font-size: 14px;
        color: #666;
        flex-wrap: wrap;
    }
    
    .newsmnstyle-author {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        color: #333;
    }
    
    .newsmnstyle-author-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 14px;
        overflow: hidden;
    }
    
    .newsmnstyle-author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .newsmnstyle-date {
        color: #999;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .newsmnstyle-date::before {
        content: '•';
        color: #ddd;
    }
    
    /* BBC Style Compact Share Buttons */
    .newsmnstyle-compact-share {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .newsmnstyle-compact-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #f0f0f0;
        color: #333;
        text-decoration: none;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    
    .newsmnstyle-compact-btn:hover {
        background: #e0e0e0;
    }
    
    .newsmnstyle-compact-btn svg {
        width: 16px;
        height: 16px;
    }
    
    .newsmnstyle-featured-image {
        margin: 30px -40px;
        overflow: hidden;
        border-radius: 0;
    }
    
    .newsmnstyle-featured-image img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease;
    }
    
    .newsmnstyle-featured-image:hover img {
        transform: scale(1.02);
    }
    
    .newsmnstyle-article-body {
        font-size: 18px;
        line-height: 1.9;
        color: #2c3e50;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        letter-spacing: 0.01em;
        word-spacing: 0.05em;
    }
    
    .newsmnstyle-article-body p {
        margin-bottom: 28px;
        text-align: justify;
        text-justify: inter-word;
    }
    
    .newsmnstyle-article-body p:first-of-type {
        font-size: 21px;
        line-height: 1.8;
        color: #1a1a1a;
        font-weight: 400;
        margin-bottom: 32px;
    }
    
    .newsmnstyle-article-body p:first-of-type::first-letter {
        font-size: 3.5em;
        line-height: 0.8;
        float: left;
        margin: 0.1em 0.15em 0 0;
        font-weight: 700;
        color: #e31e24;
    }
    
    .newsmnstyle-article-body blockquote {
        position: relative;
        margin: 35px 0;
        padding: 40px 50px;
        background: #f8f9fa;
        border-left: 5px solid #e31e24;
        font-style: italic;
        font-size: 18px;
        line-height: 1.8;
        color: #2c3e50;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .newsmnstyle-article-body blockquote:before {
        content: '"';
        font-size: 80px;
        position: absolute;
        left: 15px;
        top: 0px;
        color: #e31e24;
        font-family: Georgia, serif;
        opacity: 0.2;
        line-height: 1;
    }
    
    .newsmnstyle-article-body blockquote:after {
        content: '"';
        font-size: 80px;
        position: absolute;
        right: 15px;
        bottom: -20px;
        color: #e31e24;
        font-family: Georgia, serif;
        opacity: 0.2;
        line-height: 1;
    }
    
    .newsmnstyle-article-body h2 {
        font-size: 30px;
        font-weight: 700;
        margin: 48px 0 24px 0;
        color: #1a1a1a;
        line-height: 1.3;
        letter-spacing: -0.02em;
    }
    
    .newsmnstyle-article-body h3 {
        font-size: 24px;
        font-weight: 600;
        margin: 40px 0 20px 0;
        color: #2c3e50;
        line-height: 1.4;
    }
    
    .newsmnstyle-article-body h4 {
        font-size: 20px;
        font-weight: 600;
        margin: 32px 0 16px 0;
        color: #34495e;
    }
    
    .newsmnstyle-article-body ul,
    .newsmnstyle-article-body ol {
        margin: 24px 0;
        padding-left: 30px;
        line-height: 1.9;
    }
    
    .newsmnstyle-article-body li {
        margin-bottom: 12px;
        padding-left: 8px;
    }
    
    .newsmnstyle-article-body strong {
        font-weight: 700;
        color: #1a1a1a;
    }
    
    .newsmnstyle-article-body em {
        font-style: italic;
        color: #555;
    }
    
    .newsmnstyle-article-body a {
        color: #e31e24;
        text-decoration: none;
        border-bottom: 1px solid rgba(227, 30, 36, 0.3);
        transition: all 0.2s ease;
    }
    
    .newsmnstyle-article-body a:hover {
        color: #c41820;
        border-bottom-color: #c41820;
    }
    
    .newsmnstyle-article-body img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 32px auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .newsmnstyle-article-body hr {
        border: none;
        border-top: 2px solid #e0e0e0;
        margin: 40px 0;
    }
    
    /* Tags */
    .newsmnstyle-tags {
        margin: 35px 0;
        padding: 25px 0;
        border-top: 2px solid #f0f0f0;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .newsmnstyle-tag {
        display: inline-block;
        padding: 8px 16px;
        margin: 5px 8px 5px 0;
        background: #f5f5f5;
        color: #555;
        text-decoration: none;
        font-size: 13px;
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    
    .newsmnstyle-tag:hover {
        background: #e31e24;
        color: #fff;
        border-color: #e31e24;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(227, 30, 36, 0.3);
    }
    
    /* Social Share - Hidden (moved to header) */
    .newsmnstyle-share {
        display: none;
    }
    
    /* Sidebar */
    .newsmnstyle-sidebar {
        position: sticky;
        top: 210px;
        align-self: start;
    }
    
    .newsmnstyle-widget {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: box-shadow 0.3s ease;
    }
    
    .newsmnstyle-widget:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    
    .newsmnstyle-widget-title {
        background: linear-gradient(135deg, #e31e24 0%, #c11a1f 100%);
        color: #fff;
        padding: 15px 20px;
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 2px 4px rgba(227, 30, 36, 0.2);
    }
    
    .newsmnstyle-widget-content {
        max-height: 700px;
        overflow-y: auto;
    }
    
    .newsmnstyle-widget-content::-webkit-scrollbar {
        width: 6px;
    }
    
    .newsmnstyle-widget-content::-webkit-scrollbar-track {
        background: #f5f5f5;
    }
    
    .newsmnstyle-widget-content::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #e31e24 0%, #c11a1f 100%);
        border-radius: 3px;
    }
    
    .newsmnstyle-widget-content::-webkit-scrollbar-thumb:hover {
        background: #e31e24;
    }
    
    .newsmnstyle-sidebar-item {
        display: flex;
        gap: 15px;
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .newsmnstyle-sidebar-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: #e31e24;
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }
    
    .newsmnstyle-sidebar-item:last-child {
        border-bottom: none;
    }
    
    .newsmnstyle-sidebar-item:hover {
        background: #f8f9fa;
    }
    
    .newsmnstyle-sidebar-item:hover::before {
        transform: scaleY(1);
    }
    
    .newsmnstyle-sidebar-thumb {
        width: 110px;
        height: 75px;
        object-fit: cover;
        flex-shrink: 0;
        border-radius: 6px;
        transition: transform 0.3s ease;
    }
    
    .newsmnstyle-sidebar-item:hover .newsmnstyle-sidebar-thumb {
        transform: scale(1.05);
    }
    
    .newsmnstyle-sidebar-info {
        flex: 1;
        min-width: 0;
    }
    
    .newsmnstyle-sidebar-title {
        font-size: 14px;
        line-height: 1.4;
        color: #333;
        font-weight: 600;
        margin: 0 0 10px 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.3s ease;
    }
    
    .newsmnstyle-sidebar-item:hover .newsmnstyle-sidebar-title {
        color: #e31e24;
    }
    
    .newsmnstyle-sidebar-time {
        font-size: 12px;
        color: #999;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .newsmnstyle-sidebar-time::before {
        content: '🕒';
        font-size: 11px;
    }
    
    /* Comments Section */
    .newsmnstyle-comments {
        margin-top: 50px;
        padding-top: 40px;
        border-top: 3px solid #e0e0e0;
    }
    
    .newsmnstyle-comments h2 {
        font-size: 28px;
        margin-bottom: 25px;
        color: #1a1a1a;
        font-weight: 700;
    }
    
    .newsmnstyle-comment-form {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 30px;
        border-radius: 8px;
        margin-bottom: 35px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .newsmnstyle-comment-form h3 {
        font-size: 20px;
        margin: 0 0 20px 0;
        color: #333;
        font-weight: 700;
    }
    
    .newsmnstyle-form-group {
        margin-bottom: 20px;
    }
    
    .newsmnstyle-form-label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-size: 14px;
        font-weight: 600;
    }
    
    .newsmnstyle-form-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s ease;
    }
    
    .newsmnstyle-form-input:focus {
        outline: none;
        border-color: #e31e24;
        box-shadow: 0 0 0 3px rgba(227, 30, 36, 0.1);
    }
    
    .newsmnstyle-form-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        resize: vertical;
        min-height: 120px;
        transition: all 0.3s ease;
    }
    
    .newsmnstyle-form-textarea:focus {
        outline: none;
        border-color: #e31e24;
        box-shadow: 0 0 0 3px rgba(227, 30, 36, 0.1);
    }
    
    .newsmnstyle-btn-submit {
        padding: 12px 35px;
        background: linear-gradient(135deg, #e31e24 0%, #c11a1f 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(227, 30, 36, 0.3);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .newsmnstyle-btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(227, 30, 36, 0.4);
    }
    
    .newsmnstyle-btn-submit:active {
        transform: translateY(0);
    }
    
    .newsmnstyle-comment {
        background: white;
        padding: 25px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .newsmnstyle-comment:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #d0d0d0;
    }
    
    .newsmnstyle-comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .newsmnstyle-comment-author {
        font-weight: 700;
        color: #333;
        font-size: 15px;
    }
    
    .newsmnstyle-comment-time {
        color: #999;
        font-size: 13px;
    }
    
    .newsmnstyle-comment-text {
        color: #555;
        line-height: 1.7;
        font-size: 15px;
    }
    
    /* Related Articles */
    .newsmnstyle-related {
        margin-top: 60px;
        padding-top: 40px;
        border-top: 3px solid #e0e0e0;
    }
    
    .newsmnstyle-related h2 {
        font-size: 28px;
        margin-bottom: 30px;
        color: #1a1a1a;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    
    .newsmnstyle-related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    
    .newsmnstyle-related-item {
        text-decoration: none;
        display: block;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .newsmnstyle-related-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .newsmnstyle-related-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .newsmnstyle-related-item:hover .newsmnstyle-related-img {
        transform: scale(1.1);
    }
    
    .newsmnstyle-related-content {
        padding: 20px;
    }
    
    .newsmnstyle-related-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        line-height: 1.4;
        transition: color 0.3s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .newsmnstyle-related-item:hover .newsmnstyle-related-title {
        color: #e31e24;
    }
    
    /* Success Message */
    .newsmnstyle-alert {
        padding: 15px 20px;
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 4px solid #28a745;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        font-weight: 500;
    }
    
    /* Responsive */
    @media (max-width: 968px) {
        .newsmnstyle-layout {
            grid-template-columns: 1fr;
            padding: 20px 15px;
            gap: 25px;
        }
        
        .newsmnstyle-article {
            padding: 25px 20px;
        }
        
        .newsmnstyle-sidebar {
            position: static !important;
            top: auto !important;
        }
        
        .newsmnstyle-article-title {
            font-size: 26px;
        }
        
        .newsmnstyle-featured-image {
            margin: 25px -20px;
        }
        
        .newsmnstyle-widget-content {
            max-height: 500px !important;
        }
        
        .newsmnstyle-related-grid {
            grid-template-columns: 1fr;
        }
        
        .newsmnstyle-sidebar-thumb {
            width: 90px;
            height: 65px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.newsmnstyle-sidebar');
        const header = document.querySelector('.header');
        
        function updateSidebarPosition() {
            if (sidebar && header) {
                const headerHeight = header.offsetHeight;
                sidebar.style.top = (headerHeight + 10) + 'px';
            }
        }
        
        updateSidebarPosition();
        
        if (header && 'ResizeObserver' in window) {
            const resizeObserver = new ResizeObserver(updateSidebarPosition);
            resizeObserver.observe(header);
        }
        
        window.addEventListener('resize', updateSidebarPosition);
    });
    
    function copyToClipboard() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(function() {
            alert('Холбоос амжилттай хуулагдлаа!');
        }, function() {
            alert('Холбоос хуулахад алдаа гарлаа!');
        });
    }
    
    function toggleShareMenu(event) {
        event.preventDefault();
        const menu = document.getElementById('shareMenu');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
    
    // Close share menu when clicking outside
    document.addEventListener('click', function(event) {
        const shareBtn = document.querySelector('.newsmnstyle-compact-btn');
        const shareMenu = document.getElementById('shareMenu');
        if (shareMenu && !event.target.closest('.newsmnstyle-compact-share')) {
            shareMenu.style.display = 'none';
        }
    });
</script>

<style>
    .share-menu {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 8px;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 8px;
        min-width: 200px;
        z-index: 1000;
    }
    
    .share-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #333;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        transition: background 0.2s ease;
    }
    
    .share-menu a:hover {
        background: #f5f5f5;
    }
    
    .share-menu a svg {
        width: 18px;
        height: 18px;
    }
</style>

<div class="newsmnstyle-layout">
    <!-- Main Article -->
    <article class="newsmnstyle-article">
       
        
        <!-- Article Header -->
        <header class="newsmnstyle-article-header">
            <h1 class="newsmnstyle-article-title">{{ $article->title }}</h1>
            <div class="newsmnstyle-article-meta">
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    <div class="newsmnstyle-author">
                        <div class="newsmnstyle-author-avatar">
                            @if($article->author->avatar)
                                <img src="{{ asset('storage/' . $article->author->avatar) }}" alt="{{ $article->author->name }}">
                            @else
                                {{ strtoupper(substr($article->author->name, 0, 1)) }}
                            @endif
                        </div>
                        <span>{{ $article->author->name }}</span>
                    </div>
                    <span class="newsmnstyle-date">{{ $article->published_at->locale('mn')->diffForHumans() }}</span>
                    <span class="newsmnstyle-date">{{ number_format($article->views ?? 0) }} үзсэн</span>
                </div>
                
                <div class="newsmnstyle-compact-share" style="position: relative;">
                    <button onclick="toggleShareMenu(event)" class="newsmnstyle-compact-btn">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/>
                        </svg>
                        Share
                    </button>
                    
                    <div id="shareMenu" class="share-menu">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank">
                            <svg fill="#1877f2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank">
                            <svg fill="#1da1f2" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            Twitter
                        </a>
                        <a href="#" onclick="copyToClipboard(); return false;">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg>
                            Холбоос хуулах
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Featured Image -->
        @if($article->featured_image)
            <div class="newsmnstyle-featured-image">
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}">
            </div>
        @endif

        <!-- Article Body -->
        <div class="newsmnstyle-article-body">
            {!! $article->content !!}
        </div>

        <!-- Tags -->
        @if($article->tags->count() > 0)
            <div class="newsmnstyle-tags">
                @foreach($article->tags as $tag)
                    <a href="{{ route('tag.show', $tag->slug) }}" class="newsmnstyle-tag">#{{ $tag->name }}</a>
                @endforeach
            </div>
        @endif

        <!-- Share Buttons -->
        <div class="newsmnstyle-share">
            <h3>Хуваалцах:</h3>
            <div class="newsmnstyle-share-buttons">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                   target="_blank" class="newsmnstyle-share-btn facebook">
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" 
                   target="_blank" class="newsmnstyle-share-btn twitter">
                    Twitter
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" 
                   target="_blank" class="newsmnstyle-share-btn linkedin">
                    LinkedIn
                </a>
                <button onclick="copyToClipboard()" class="newsmnstyle-share-btn copy" style="border: none; cursor: pointer;">
                    Холбоос хуулах
                </button>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="newsmnstyle-comments">
            <h2>Сэтгэгдэл ({{ $article->comments->count() }})</h2>

            @if(session('success'))
                <div class="newsmnstyle-alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Comment Form -->
            <div class="newsmnstyle-comment-form">
                <h3>Сэтгэгдэл үлдээх</h3>
                <form action="{{ route('article.comment', $article->slug) }}" method="POST">
                    @csrf
                    <div class="newsmnstyle-form-group">
                        <label class="newsmnstyle-form-label">Нэр *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="newsmnstyle-form-input">
                        @error('name')
                            <span style="color: #dc3545; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="newsmnstyle-form-group">
                        <label class="newsmnstyle-form-label">Сэтгэгдэл *</label>
                        <textarea name="comment" required class="newsmnstyle-form-textarea">{{ old('comment') }}</textarea>
                        @error('comment')
                            <span style="color: #dc3545; font-size: 13px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="newsmnstyle-btn-submit">Илгээх</button>
                </form>
            </div>

            <!-- Comments List -->
            @if($article->comments->count() > 0)
                @foreach($article->comments as $comment)
                    <div class="newsmnstyle-comment">
                        <div class="newsmnstyle-comment-header">
                            <span class="newsmnstyle-comment-author">{{ $comment->name }}</span>
                            <span class="newsmnstyle-comment-time">{{ $comment->created_at->locale('mn')->diffForHumans() }}</span>
                        </div>
                        <p class="newsmnstyle-comment-text">{{ $comment->comment }}</p>
                    </div>
                @endforeach
            @else
                <p style="color: #999; text-align: center; padding: 30px; background: #f9f9f9; border-radius: 4px;">
                    Одоогоор сэтгэгдэл байхгүй байна. Эхний сэтгэгдэлээ үлдээнэ үү!
                </p>
            @endif
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->count() > 0)
            <section class="newsmnstyle-related">
                <h2>Холбоотой мэдээ</h2>
                <div class="newsmnstyle-related-grid">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('article.show', $related->slug) }}" class="newsmnstyle-related-item">
                            @if($related->featured_image)
                                <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="newsmnstyle-related-img">
                            @endif
                            <div class="newsmnstyle-related-content">
                                <h3 class="newsmnstyle-related-title">{{ $related->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
    
    <!-- Sidebar -->
    <aside class="newsmnstyle-sidebar">
        <div class="newsmnstyle-widget">
            <h3 class="newsmnstyle-widget-title">Эрэлттэй</h3>
            <div class="newsmnstyle-widget-content">
                @foreach($latestArticles as $latest)
                    <a href="{{ route('article.show', $latest->slug) }}" class="newsmnstyle-sidebar-item">
                        @if($latest->featured_image)
                            <img src="{{ asset('storage/' . $latest->featured_image) }}" alt="{{ $latest->title }}" class="newsmnstyle-sidebar-thumb">
                        @endif
                        <div class="newsmnstyle-sidebar-info">
                            <h4 class="newsmnstyle-sidebar-title">{{ $latest->title }}</h4>
                            <div class="newsmnstyle-sidebar-time">{{ $latest->published_at->locale('mn')->diffForHumans() }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </aside>
</div>
@endsection
