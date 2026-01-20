<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BBC Style News')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://raymond-raptorial-unfoundedly.ngrok-free.dev/css/style.css">

    <style>
        @keyframes scroll-left {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        
        #currency-ticker:hover {
            animation-play-state: paused;
        }
        .btn-signin-text { display: inline; }
        .btn-signin-icon { display: none; }
        .nav-link-login { display: none; }
        
        @media (max-width: 768px) {
            .btn-signin-text { display: none; }
            .btn-signin-icon { display: inline; }
            .header-actions { display: none !important; }
            .nav-link-login { display: block; }
            
            .currency-item-hide-mobile { display: none !important; }
            
            #currency-ticker {
                animation: scroll-left 6s linear infinite !important;
            }
            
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
    <div style="background: #ffffff; color: #333; padding: 0.2rem 0; font-size: 0.7rem;">
        <div class="header-container topbar-content" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.4rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="display: flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.5rem; background: #f5f5f5; border-radius: 3px; height: 26px;">
                    <span style="font-size: 0.7rem;">📅</span>
                    <span id="current-date" style="font-weight: 500; color: #555; font-size: 0.7rem; line-height: 1;"></span>
                </span>
                <span style="display: flex; align-items: center; gap: 0.3rem; padding: 0.25rem 0.5rem; background: #f5f5f5; border-radius: 3px; height: 26px;">
                    <span id="weather-icon" style="font-size: 1rem; line-height: 1;">🌤️</span>
                    <span style="font-weight: 500; font-size: 0.65rem; color: #555; line-height: 1;">УБ</span>
                    <span id="weather-temp" style="font-weight: 600; color: #2196F3; font-size: 0.75rem; line-height: 1;">-15°C</span>
                    <span id="weather-condition" style="font-size: 0.6rem; color: #777; font-style: italic; line-height: 1;"></span>
                </span>
            </div>
            <div style="flex: 1; max-width: 600px; display: flex; align-items: center; gap: 0.4rem;">
                <span style="font-size: 0.65rem; color: #666; font-weight: 500; white-space: nowrap; letter-spacing: 0.3px;">💱 Валютын ханш:</span>
                <div style="flex: 1; overflow: hidden; background: linear-gradient(90deg, rgba(255,255,255,0) 0%, #f5f5f5 10%, #f5f5f5 90%, rgba(255,255,255,0) 100%); border-radius: 3px; padding: 0.2rem 0; position: relative;">
                    <div id="currency-ticker" style="display: flex; align-items: center; gap: 0.35rem; animation: scroll-left 8s linear infinite; white-space: nowrap;">
                    <!-- First set -->
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #4CAF50; font-size: 0.7rem;">💵</span>
                        <span id="usd-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">3,420</span>
                        <span id="usd-trend" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #2196F3; font-size: 0.7rem;">💶</span>
                        <span id="eur-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,173</span>
                        <span id="eur-trend" style="font-size: 0.6rem;">📉</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #f44336; font-size: 0.7rem;">💴</span>
                        <span id="jpy-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">23.45</span>
                        <span id="jpy-trend" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #9C27B0; font-size: 0.7rem;">💷</span>
                        <span id="gbp-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,890</span>
                        <span id="gbp-trend" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #FF9800; font-size: 0.7rem;">🇨🇳</span>
                        <span id="cny-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">528</span>
                        <span id="cny-trend" style="font-size: 0.6rem;">➡️</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #00BCD4; font-size: 0.7rem;">🇰🇷</span>
                        <span id="krw-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">2.87</span>
                        <span id="krw-trend" style="font-size: 0.6rem;">📉</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #E91E63; font-size: 0.7rem;">🇷🇺</span>
                        <span id="rub-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">38.50</span>
                        <span id="rub-trend" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem;">
                        <span style="font-weight: 600; color: #607D8B; font-size: 0.7rem;">🇨🇭</span>
                        <span id="chf-rate" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,350</span>
                        <span id="chf-trend" style="font-size: 0.6rem;">➡️</span>
                    </span>
                    <!-- Duplicate set for seamless loop -->
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #4CAF50; font-size: 0.7rem;">💵</span>
                        <span class="usd-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">3,420</span>
                        <span class="usd-trend-dup" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #2196F3; font-size: 0.7rem;">💶</span>
                        <span class="eur-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,173</span>
                        <span class="eur-trend-dup" style="font-size: 0.6rem;">📉</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #f44336; font-size: 0.7rem;">💴</span>
                        <span class="jpy-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">23.45</span>
                        <span class="jpy-trend-dup" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #9C27B0; font-size: 0.7rem;">💷</span>
                        <span class="gbp-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,890</span>
                        <span class="gbp-trend-dup" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #FF9800; font-size: 0.7rem;">🇨🇳</span>
                        <span class="cny-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">528</span>
                        <span class="cny-trend-dup" style="font-size: 0.6rem;">➡️</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #00BCD4; font-size: 0.7rem;">🇰🇷</span>
                        <span class="krw-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">2.87</span>
                        <span class="krw-trend-dup" style="font-size: 0.6rem;">📉</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem; border-right: 1px solid #ddd;">
                        <span style="font-weight: 600; color: #E91E63; font-size: 0.7rem;">🇷🇺</span>
                        <span class="rub-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">38.50</span>
                        <span class="rub-trend-dup" style="font-size: 0.6rem;">📈</span>
                    </span>
                    <span class="currency-item-hide-mobile" style="display: inline-flex; align-items: center; gap: 0.2rem; padding: 0.1rem 0.35rem;">
                        <span style="font-weight: 600; color: #607D8B; font-size: 0.7rem;">🇨🇭</span>
                        <span class="chf-rate-dup" style="font-weight: 600; color: #333; font-size: 0.65rem;">4,350</span>
                        <span class="chf-trend-dup" style="font-size: 0.6rem;">➡️</span>
                    </span>
                    </div>
                </div>
            </div>
        </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Separator Line -->
    <div style="height: 1px; background: #e0e0e0;"></div>
    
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
                            const condition = forecast.getElementsByTagName('condition')[0]?.textContent || '';
                            
                            if (temp) {
                                const tempNum = parseInt(temp);
                                const icon = document.getElementById('weather-icon');
                                const conditionEl = document.getElementById('weather-condition');
                                
                                // Update temperature
                                document.getElementById('weather-temp').textContent = `${temp}°C`;
                                
                                // Update condition text and icon
                                let conditionMN = '';
                                if (condition.includes('Clear') || condition.includes('Sunny')) {
                                    conditionMN = 'Нартай';
                                    icon.textContent = '☀️';
                                } else if (condition.includes('Cloud')) {
                                    if (condition.includes('Partly')) {
                                        conditionMN = 'Нартай үүлтэй';
                                        icon.textContent = '⛅';
                                    } else {
                                        conditionMN = 'Үүлэрхэг';
                                        icon.textContent = '☁️';
                                    }
                                } else if (condition.includes('Rain')) {
                                    conditionMN = 'Бороотой';
                                    icon.textContent = '🌧️';
                                } else if (condition.includes('Snow')) {
                                    conditionMN = 'Цастай';
                                    icon.textContent = '🌨️';
                                } else if (condition.includes('Storm') || condition.includes('Thunder')) {
                                    conditionMN = 'Аянга цахилгаан';
                                    icon.textContent = '⛈️';
                                } else if (condition.includes('Fog') || condition.includes('Mist')) {
                                    conditionMN = 'Манантай';
                                    icon.textContent = '🌫️';
                                } else if (condition.includes('Wind')) {
                                    conditionMN = 'Салхитай';
                                    icon.textContent = '💨';
                                } else {
                                    // Temperature-based default icons
                                    if (tempNum > 25) {
                                        conditionMN = 'Халуун';
                                        icon.textContent = '🔥';
                                    } else if (tempNum > 15) {
                                        conditionMN = 'Нартай';
                                        icon.textContent = '☀️';
                                    } else if (tempNum > 5) {
                                        conditionMN = 'Дулаахан';
                                        icon.textContent = '🌤️';
                                    } else if (tempNum > -5) {
                                        conditionMN = 'Үүлэрхэг';
                                        icon.textContent = '☁️';
                                    } else if (tempNum > -20) {
                                        conditionMN = 'Хүйтэн';
                                        icon.textContent = '❄️';
                                    } else {
                                        conditionMN = 'Маш хүйтэн';
                                        icon.textContent = '🥶';
                                    }
                                }
                                
                                if (conditionEl) {
                                    conditionEl.textContent = conditionMN;
                                }
                                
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
                const response = await fetch('https://monxansh.appspot.com/xansh.html?currency=USD|EUR|JPY|GBP|CNY|KRW|RUB|CHF');
                
                if (response.ok) {
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Parse table rows
                    const rows = doc.querySelectorAll('table tr');
                    
                    const currencyMap = {
                        'USD': 'usd-rate',
                        'EUR': 'eur-rate',
                        'JPY': 'jpy-rate',
                        'GBP': 'gbp-rate',
                        'CNY': 'cny-rate',
                        'KRW': 'krw-rate',
                        'RUB': 'rub-rate',
                        'CHF': 'chf-rate'
                    };
                    
                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length >= 2) {
                            const currency = cells[0].textContent.trim();
                            const rate = cells[1].textContent.trim().replace(/,/g, '');
                            
                            if (currencyMap[currency]) {
                                const elementId = currencyMap[currency];
                                const element = document.getElementById(elementId);
                                if (element) {
                                    const formattedRate = parseFloat(rate).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                                    element.textContent = formattedRate;
                                    // Update duplicate
                                    const dupElements = document.querySelectorAll('.' + elementId.replace('-rate', '-rate-dup'));
                                    dupElements.forEach(dup => dup.textContent = formattedRate);
                                }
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
