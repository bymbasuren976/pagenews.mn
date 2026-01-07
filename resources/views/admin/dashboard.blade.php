@extends('admin.layout')

@section('title', 'Хяналтын самбар - Админ Хэсэг')

@section('content')
<style>
    .dashboard-header {
        margin-bottom: 2.5rem;
    }
    
    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }
    
    .dashboard-subtitle {
        color: #718096;
        font-size: 1rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    
    .stat-card {
        background: white;
        padding: 1.75rem;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gradient-from), var(--gradient-to));
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .stat-card.purple {
        --gradient-from: #667eea;
        --gradient-to: #764ba2;
    }
    
    .stat-card.pink {
        --gradient-from: #f093fb;
        --gradient-to: #f5576c;
    }
    
    .stat-card.blue {
        --gradient-from: #4facfe;
        --gradient-to: #00f2fe;
    }
    
    .stat-card.green {
        --gradient-from: #43e97b;
        --gradient-to: #38f9d7;
    }
    
    .stat-card.orange {
        --gradient-from: #fa709a;
        --gradient-to: #fee140;
    }
    
    .stat-card.teal {
        --gradient-from: #30cfd0;
        --gradient-to: #330867;
    }
    
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: linear-gradient(135deg, var(--gradient-from), var(--gradient-to));
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #718096;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    
    .stat-change {
        font-size: 0.875rem;
        color: #48bb78;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .chart-container {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 2.5rem;
    }
    
    .chart-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .chart-title i {
        color: #667eea;
    }
    
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 1.5rem;
    }
    
    .user-stats-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .user-stats-table thead {
        background: #f8f9fa;
    }
    
    .user-stats-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #2d3748;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .user-stats-table td {
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
        color: #4a5568;
    }
    
    .user-stats-table tr:hover {
        background: #f8f9fa;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }
    
    .user-initial {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .badge-purple {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }
    
    .badge-green {
        background: rgba(72, 187, 120, 0.1);
        color: #48bb78;
    }
    
    .badge-blue {
        background: rgba(66, 153, 225, 0.1);
        color: #4299e1;
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div>
    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Хяналтын самбар</h1>
        <p class="dashboard-subtitle">Систем үйл ажиллагааны тойм мэдээлэл</p>
    </div>
    
    <!-- Date Filter -->
    <div style="background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between;">
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <button onclick="filterDashboard('all')" id="filter-all" class="filter-btn active" style="padding: 0.5rem 1.25rem; border: 2px solid #667eea; background: #667eea; color: white; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-infinity"></i> Бүгд
                </button>
                <button onclick="filterDashboard('week')" id="filter-week" class="filter-btn" style="padding: 0.5rem 1.25rem; border: 2px solid #667eea; background: white; color: #667eea; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-calendar-week"></i> Энэ 7 хоногт
                </button>
                <button onclick="filterDashboard('month')" id="filter-month" class="filter-btn" style="padding: 0.5rem 1.25rem; border: 2px solid #667eea; background: white; color: #667eea; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-calendar-alt"></i> Энэ сард
                </button>
                <button onclick="filterDashboard('year')" id="filter-year" class="filter-btn" style="padding: 0.5rem 1.25rem; border: 2px solid #667eea; background: white; color: #667eea; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-calendar"></i> Энэ жилд
                </button>
            </div>
            <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #4a5568; font-size: 0.875rem;">Эхлэх:</label>
                    <input type="date" id="start-date" style="padding: 0.5rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <label style="font-weight: 600; color: #4a5568; font-size: 0.875rem;">Дуусах:</label>
                    <input type="date" id="end-date" style="padding: 0.5rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem;">
                </div>
                <button onclick="filterDashboard('custom')" style="padding: 0.5rem 1.25rem; border: 2px solid #48bb78; background: #48bb78; color: white; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-filter"></i> Шүүх
                </button>
            </div>
        </div>
        
        @if(request('filter') && request('filter') != 'all')
        <div style="margin-top: 1rem; padding: 0.75rem 1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-info-circle"></i>
            <span style="font-weight: 600;">
                @if(request('filter') == 'week')
                    Энэ 7 хоногийн мэдээлэл: {{ \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d') }} - {{ \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d') }}
                @elseif(request('filter') == 'month')
                    Энэ сарын мэдээлэл: {{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }} - {{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}
                @elseif(request('filter') == 'year')
                    Энэ жилийн мэдээлэл: {{ \Carbon\Carbon::now()->startOfYear()->format('Y-m-d') }} - {{ \Carbon\Carbon::now()->endOfYear()->format('Y-m-d') }}
                @elseif(request('filter') == 'custom' && request('start_date') && request('end_date'))
                    Сонгосон хугацаа: {{ request('start_date') }} - {{ request('end_date') }}
                @endif
            </span>
        </div>
        @endif
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card pink">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Нийт мэдээ</div>
                    <div class="stat-value">{{ $stats['total_articles'] }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i>
                        <span>Нийтлэгдсэн</span>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Нийт ангилал</div>
                    <div class="stat-value">{{ $stats['total_categories'] }}</div>
                    <div class="stat-change">
                        <i class="fas fa-check-circle"></i>
                        <span>Идэвхтэй</span>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-folder"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card green">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Нийт таг</div>
                    <div class="stat-value">{{ $stats['total_tags'] }}</div>
                    <div class="stat-change">
                        <i class="fas fa-check-circle"></i>
                        <span>Бүртгэгдсэн</span>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card purple">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Нийт үзсэн</div>
                    <div class="stat-value">{{ number_format($stats['total_views']) }}</div>
                    <div class="stat-change">
                        <i class="fas fa-eye"></i>
                        <span>Үзэлт</span>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card pink">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Нийтлэгдсэн</div>
                    <div class="stat-value">{{ $stats['published_articles'] }}</div>
                    <div class="stat-change">
                        <i class="fas fa-check-circle"></i>
                        <span>Идэвхтэй</span>
                    </div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-globe"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Statistics Table -->
    <div class="chart-container">
        <h2 class="chart-title">
            <i class="fas fa-users"></i>
            Хэрэглэгчдийн статистик
        </h2>
        <div style="overflow-x: auto;">
            <table class="user-stats-table">
                <thead>
                    <tr>
                        <th>Хэрэглэгч</th>
                        <th style="text-align: center;">Нийтэлсэн мэдээ</th>
                        <th style="text-align: center;">Нийт үзэлт</th>
                        <th style="text-align: center;">Дундаж үзэлт</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($userStats as $userStat)
                    <tr>
                        <td>
                            <div class="user-info">
                                @if($userStat['avatar'])
                                    <img src="{{ asset('storage/' . $userStat['avatar']) }}" alt="{{ $userStat['name'] }}" class="user-avatar">
                                @else
                                    <div class="user-initial">
                                        {{ strtoupper(substr($userStat['name'], 0, 1)) }}
                                    </div>
                                @endif
                                <span style="font-weight: 500; color: #2d3748;">{{ $userStat['name'] }}</span>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-purple">
                                <i class="fas fa-newspaper"></i>
                                {{ $userStat['articles_count'] }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-green">
                                <i class="fas fa-eye"></i>
                                {{ number_format($userStat['total_views']) }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-blue">
                                <i class="fas fa-chart-line"></i>
                                {{ number_format($userStat['average_views'], 1) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem; color: #a0aec0;">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 0.5rem; display: block;"></i>
                            Мэдээлэл байхгүй байна
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="charts-grid">
        <div class="chart-container">
            <h2 class="chart-title">
                <i class="fas fa-chart-bar"></i>
                Зохиогчдын үзэлт
            </h2>
            <canvas id="authorViewsChart" style="max-height: 300px;"></canvas>
        </div>
        
        <div class="chart-container">
            <h2 class="chart-title">
                <i class="fas fa-comments"></i>
                Хамгийн их сэтгэгдэлтэй
            </h2>
            <canvas id="topCommentsChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
    
    <!-- Top Articles Table -->
    <div class="chart-container" style="margin-top: 2rem;">
        <h2 class="chart-title">
            <i class="fas fa-fire"></i>
            Хамгийн их үзэлттэй мэдээнүүд
        </h2>
        <div style="overflow-x: auto;">
            <table class="user-stats-table">
                <thead>
                    <tr>
                        <th>Мэдээний нэр</th>
                        <th style="text-align: center;">Ангилал</th>
                        <th style="text-align: center;">Зохиогч</th>
                        <th style="text-align: center;">Нийтлэгдсэн</th>
                        <th style="text-align: center;">Үзэлт</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topArticles as $article)
                    <tr>
                        <td>
                            <div style="font-weight: 500; color: #2d3748;">
                                <a href="{{ route('article.show', $article->slug) }}" target="_blank" style="color: #2d3748; text-decoration: none;">
                                    {{ Str::limit($article->title, 60) }}
                                </a>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-blue">
                                {{ $article->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <div class="user-info">
                                @if($article->author)
                                    @if($article->author->avatar)
                                        <img src="{{ asset('storage/' . $article->author->avatar) }}" alt="{{ $article->author->name }}" class="user-avatar">
                                    @else
                                        <div class="user-initial">
                                            {{ strtoupper(substr($article->author->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span style="font-weight: 500; color: #2d3748;">{{ $article->author->name }}</span>
                                @else
                                    <span style="color: #a0aec0;">N/A</span>
                                @endif
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                                <span style="font-weight: 500; color: #2d3748; font-size: 0.875rem;">
                                    {{ $article->created_at->format('Y-m-d') }}
                                </span>
                                <span style="color: #a0aec0; font-size: 0.75rem;">
                                    {{ $article->created_at->format('H:i') }}
                                </span>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-green">
                                <i class="fas fa-eye"></i>
                                {{ number_format($article->views) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: #a0aec0;">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 0.5rem; display: block;"></i>
                            Мэдээ байхгүй байна
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Prepare author data with avatars
    const authorData = {!! json_encode($authorViews) !!};
    
    // Author Views Chart
    const authorCtx = document.getElementById('authorViewsChart').getContext('2d');
    
    // Custom plugin to draw avatars on Y-axis
    const avatarPlugin = {
        id: 'avatarPlugin',
        afterDraw: (chart) => {
            const ctx = chart.ctx;
            const yAxis = chart.scales.y;
            const xAxis = chart.scales.x;
            
            yAxis.ticks.forEach((tick, index) => {
                const author = authorData[index];
                if (!author) return;
                
                const y = yAxis.getPixelForTick(index);
                const x = xAxis.left - 40; // Position to the left of Y-axis
                const avatarY = y - 30; // Position above the label
                
                // Draw avatar circle background
                ctx.save();
                ctx.beginPath();
                ctx.arc(x, avatarY, 18, 0, Math.PI * 2);
                ctx.closePath();
                ctx.fillStyle = '#667eea';
                ctx.fill();
                ctx.lineWidth = 2;
                ctx.strokeStyle = '#fff';
                ctx.stroke();
                
                // Draw avatar or initial
                if (author.avatar) {
                    const img = new Image();
                    img.src = "{{ asset('storage') }}/" + author.avatar;
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(x, avatarY, 16, 0, Math.PI * 2);
                    ctx.closePath();
                    ctx.clip();
                    ctx.drawImage(img, x - 16, avatarY - 16, 32, 32);
                    ctx.restore();
                } else {
                    ctx.fillStyle = '#fff';
                    ctx.font = 'bold 14px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(author.name.charAt(0).toUpperCase(), x, avatarY);
                }
                
                ctx.restore();
            });
        }
    };
    
    new Chart(authorCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($authorViews->pluck('name')) !!},
            datasets: [
                {
                    label: 'Нийт үзэлт',
                    data: {!! json_encode($authorViews->pluck('total_views')) !!},
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    xAxisID: 'x'
                },
                {
                    label: 'Мэдээний тоо',
                    data: {!! json_encode($authorViews->pluck('articles_count')) !!},
                    backgroundColor: 'rgba(240, 147, 251, 0.8)',
                    borderColor: 'rgba(240, 147, 251, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    xAxisID: 'x1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            layout: {
                padding: {
                    left: 50
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 13,
                            weight: '600'
                        },
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label === 'Нийт үзэлт') {
                                return label + ': ' + context.parsed.x.toLocaleString();
                            } else {
                                return label + ': ' + context.parsed.x;
                            }
                        }
                    }
                }
            },
            scales: {
                x: {
                    type: 'linear',
                    position: 'bottom',
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    },
                    title: {
                        display: true,
                        text: 'Нийт үзэлт',
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#667eea'
                    }
                },
                x1: {
                    type: 'linear',
                    position: 'top',
                    beginAtZero: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12
                        }
                    },
                    title: {
                        display: true,
                        text: 'Мэдээний тоо',
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#f093fb'
                    }
                },
                y: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            }
        },
        plugins: [avatarPlugin]
    });
    
    // Top Commented Articles Chart
    const commentsCtx = document.getElementById('topCommentsChart').getContext('2d');
    new Chart(commentsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topCommentedArticles->pluck('title')->map(function($title) { return \Str::limit($title, 30); })) !!},
            datasets: [{
                label: 'Сэтгэгдэл',
                data: {!! json_encode($topCommentedArticles->pluck('comments_count')) !!},
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'Сэтгэгдэл: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 12
                        },
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
    
    // Filter functionality
    function filterDashboard(type) {
        let url = '{{ route("admin.dashboard") }}?filter=' + type;
        
        if (type === 'custom') {
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            
            if (!startDate || !endDate) {
                alert('Эхлэх болон дуусах огноо сонгоно уу!');
                return;
            }
            
            url += '&start_date=' + startDate + '&end_date=' + endDate;
        }
        
        window.location.href = url;
    }
    
    // Update filter button styles
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentFilter = urlParams.get('filter') || 'all';
        
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.style.background = 'white';
            btn.style.color = '#667eea';
        });
        
        // Add active class to current filter
        const activeBtn = document.getElementById('filter-' + currentFilter);
        if (activeBtn) {
            activeBtn.style.background = '#667eea';
            activeBtn.style.color = 'white';
        }
        
        // Set date inputs if custom filter
        if (currentFilter === 'custom') {
            const startDate = urlParams.get('start_date');
            const endDate = urlParams.get('end_date');
            if (startDate) document.getElementById('start-date').value = startDate;
            if (endDate) document.getElementById('end-date').value = endDate;
        }
    });
</script>
@endsection




