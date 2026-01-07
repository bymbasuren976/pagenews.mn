<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BBC Style News')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://raymond-raptorial-unfoundedly.ngrok-free.dev/css/style.css">

    <style>
        .btn-signin-text { display: inline; }
        .btn-signin-icon { display: none; }
        .nav-link-login { display: none; }
        
        @media (max-width: 768px) {
            .btn-signin-text { display: none; }
            .btn-signin-icon { display: inline; }
            .header-actions { display: none !important; }
            .nav-link-login { display: block; }
            
            .topbar-content {
                font-size: 0.7rem !important;
                gap: 0.4rem !important;
            }
            
            .topbar-content > div {
                gap: 0.5rem !important;
            }
            
            .topbar-content span {
                padding: 0.15rem 0.4rem !important;
                font-size: 0.7rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div style="background: #ffffff; color: #333; padding: 0.3rem 0; font-size: 0.75rem; border-bottom: 1px solid #e0e0e0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <div class="header-container topbar-content" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.6rem;">
            <div style="display: flex; align-items: center; gap: 0.8rem;">
                <span style="display: flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.5rem; background: #f5f5f5; border-radius: 4px;">
                    <span style="font-size: 0.8rem;">📅</span>
                    <span id="current-date" style="font-weight: 500; color: #555;"></span>
                </span>
                <span style="display: flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.5rem; background: #f5f5f5; border-radius: 4px;">
                    <span style="font-size: 0.8rem;">🌡️</span>
                    <span style="font-weight: 500; font-size: 0.7rem; color: #555;">УБ</span>
                    <span id="weather-temp" style="font-weight: 600; color: #2196F3;">-15°C</span>
                </span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.7rem;">
                <span style="display: flex; align-items: center; gap: 0.25rem; padding: 0.2rem 0.5rem; background: #f5f5f5; border-radius: 4px;">
                    <span style="font-weight: 600; color: #4CAF50; font-size: 0.85rem;">$</span>
                    <span id="usd-rate" style="font-weight: 600; color: #333;">3,420</span>
                    <span style="opacity: 0.6; font-size: 0.65rem;">₮</span>
                </span>
                <span style="display: flex; align-items: center; gap: 0.25rem; padding: 0.2rem 0.5rem; background: #f5f5f5; border-radius: 4px;">
                    <span style="font-weight: 600; color: #2196F3; font-size: 0.85rem;">€</span>
                    <span id="eur-rate" style="font-weight: 600; color: #333;">4,173</span>
                    <span style="opacity: 0.6; font-size: 0.65rem;">₮</span>
                </span>
            </div>
        </div>
    </div>
    
    <header class="header">
        <div class="header-container">
            <div class="header-top" style="padding: 0.5rem 0; display: flex; align-items: center; justify-content: center; position: relative;">
                <button class="menu-toggle" style="position: absolute; left: 0; top: 50%; transform: translateY(-50%);">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="logo">
                    <a href="{{ route('home') }}" style="text-decoration: none; font-size: 2.5rem; font-weight: bold; color: #000; font-family: Georgia, serif;">
                        PageNews.mn
                    </a>
                </div>
                <div class="header-actions" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%);">
                    <a href="{{ route('admin.login') }}" class="btn-signin">
                        <span class="btn-signin-text">Нэвтрэх</span>
                        <span class="btn-signin-icon">👤</span>
                    </a>
                </div>
            </div>
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Нүүр</a>
                @foreach(\App\Models\Category::where('is_active', true)->whereNull('parent_id')->orderBy('order')->get() as $cat)
                    @php
                        // Check if current route is this category or any of its children
                        $isActive = false;
                        $isParentActive = false;
                        if (request()->is('category/'.$cat->slug) && !isset($category->parent_id)) {
                            $isActive = true;
                        } elseif (isset($parentCategory) && $parentCategory && $parentCategory->id == $cat->id) {
                            $isParentActive = true;
                        }
                    @endphp
                    <a href="{{ route('category.show', $cat->slug) }}" class="nav-link {{ $isActive ? 'active' : '' }} {{ $isParentActive ? 'active-parent' : '' }}">{{ $cat->name }}</a>
                @endforeach
                <a href="{{ route('admin.login') }}" class="nav-link nav-link-login" style="border-top: 1px solid #e0e0e0; margin-top: 0.5rem; padding-top: 0.5rem;">
                    👤 Нэвтрэх
                </a>
            </nav>
        </div>
    </header>

    <main style="margin-top: 0; padding-top: 0;">
        @yield('content')
    </main>

    <script>
        // Mongolian date formatting
        function getMongolianDate() {
            const now = new Date();
            const days = ['Ням', 'Даваа', 'Мягмар', 'Лхагва', 'Пүрэв', 'Баасан', 'Бямба'];
            const months = ['сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын', 'сарын'];
            
            const month = now.getMonth() + 1;
            const day = now.getDate();
            const dayName = days[now.getDay()];
            
            return `${month} ${months[0]} ${day}, ${dayName}`;
        }
        
        // Update date
        document.getElementById('current-date').textContent = getMongolianDate();
        
        // Fetch weather from weather.gov.mn
        async function fetchWeather() {
            try {
                // Using weather.gov.mn API
                const response = await fetch('https://weather.gov.mn/api/get/forecasts');
                
                if (response.ok) {
                    const xmlText = await response.text();
                    const parser = new DOMParser();
                    const xmlDoc = parser.parseFromString(xmlText, 'text/xml');
                    
                    // Find Ulaanbaatar forecast
                    const forecasts = xmlDoc.getElementsByTagName('forecast');
                    for (let forecast of forecasts) {
                        const location = forecast.getElementsByTagName('location')[0]?.textContent;
                        if (location && location.includes('УЛААНБААТАР')) {
                            const temp = forecast.getElementsByTagName('temperature')[0]?.textContent;
                            if (temp) {
                                document.getElementById('weather-temp').textContent = `${temp}°C`;
                                break;
                            }
                        }
                    }
                }
            } catch (error) {
                console.log('Weather fetch failed:', error);
            }
        }
        
        // Fetch currency rates from monxansh API
        async function fetchCurrencyRates() {
            try {
                const response = await fetch('https://monxansh.appspot.com/xansh.html?currency=USD|EUR');
                
                if (response.ok) {
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Parse table rows
                    const rows = doc.querySelectorAll('table tr');
                    
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length >= 2) {
                            const currency = cells[0].textContent.trim();
                            const rate = cells[1].textContent.trim().replace(/,/g, '');
                            
                            if (currency === 'USD') {
                                document.getElementById('usd-rate').textContent = parseFloat(rate).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                            } else if (currency === 'EUR') {
                                document.getElementById('eur-rate').textContent = parseFloat(rate).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                            }
                        }
                    });
                }
            } catch (error) {
                console.log('Currency fetch failed:', error);
            }
        }
        
        // Initial fetch
        fetchWeather();
        fetchCurrencyRates();
        
        // Update every 30 minutes
        setInterval(() => {
            fetchWeather();
            fetchCurrencyRates();
        }, 30 * 60 * 1000);
    </script>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-links">
                    <a href="#">Terms of Use</a>
                    <a href="#">About BBC</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Cookies</a>
                    <a href="#">Accessibility Help</a>
                    <a href="#">Contact</a>
                </div>
                <p class="copyright">Зохиогчийн эрх © 2025 PageNews.mn. Бүх эрх хуулиар хамгаалагдсан.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            const mainNav = document.querySelector('.main-nav');
            
            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function() {
                    mainNav.classList.toggle('active');
                    menuToggle.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
