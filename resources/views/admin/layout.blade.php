<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Админ Хэсэг')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }
        
        .admin-header {
            background: #ffffff;
            color: #2d3748;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .admin-header-content {
            max-width: 100%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
            height: 70px;
        }
        
        .admin-logo {
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .admin-logo i {
            font-size: 1.8rem;
            color: #4F46E5;
        }
        
        .admin-nav {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .admin-nav a {
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }
        
        .admin-nav a:hover {
            color: #4F46E5;
        }
        
        .admin-nav a i {
            font-size: 1.2rem;
        }
        
        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .admin-user-info span {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #2d3748;
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        .admin-user-info span::before {
            content: '';
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-btn {
            background: transparent;
            color: #64748b;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        
        .logout-btn:hover {
            color: #ef4444;
        }
        
        .admin-container {
            max-width: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: calc(100vh - 70px);
        }
        
        .admin-sidebar {
            background: #ffffff;
            width: 260px;
            padding: 2rem 0;
            border-right: 1px solid #e2e8f0;
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
            overflow-y: auto;
        }
        
        .sidebar-category {
            padding: 0 1.5rem;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        
        .sidebar-category:first-child {
            margin-top: 0;
        }
        
        .sidebar-category-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.25rem;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
        }
        
        .sidebar-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 0;
            width: 3px;
            background: #4F46E5;
            transition: height 0.2s ease;
            border-radius: 0 3px 3px 0;
        }
        
        .sidebar-menu a:hover {
            color: #4F46E5;
            background: #f8fafc;
        }
        
        .sidebar-menu a:hover::before {
            height: 100%;
        }
        
        .sidebar-menu a.active {
            color: #4F46E5;
            background: #EEF2FF;
        }
        
        .sidebar-menu a.active::before {
            height: 100%;
        }
        
        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .admin-content {
            flex: 1;
            background: #f5f7fa;
            padding: 2rem;
        }
        
        .content-wrapper {
            background: transparent;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            border: none;
        }
        
        /* Page Header Styles */
        .page-header {
            background: #ffffff;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-size: 0.95rem;
            color: #64748b;
        }
        
        /* Card Styles */
        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #4F46E5;
            color: white;
        }
        
        .btn-primary:hover {
            background: #4338CA;
        }
        
        .btn-secondary {
            background: #64748b;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #475569;
        }
        
        .btn-success {
            background: #10b981;
            color: white;
        }
        
        .btn-success:hover {
            background: #059669;
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #e2e8f0;
            color: #64748b;
        }
        
        .btn-outline:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        
        /* Table Styles */
        .table-wrapper {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8fafc;
        }
        
        th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        td {
            padding: 1rem 1.5rem;
            font-size: 0.95rem;
            color: #2d3748;
            border-bottom: 1px solid #f1f5f9;
        }
        
        tbody tr:hover {
            background: #f8fafc;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-size: 0.95rem;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        /* Badge Styles */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .alert i {
            font-size: 1.25rem;
        }
        
        /* Scrollbar styling */
        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 3px;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
        
        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                gap: 1rem;
                height: auto;
                padding: 1rem;
            }
            
            .admin-nav {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }
            
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: 0;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }
        }
    </style>
    
    <!-- Custom Choices.js styling -->
    <style>
        .choices {
            margin-bottom: 0;
        }
        
        .choices__inner {
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            padding: 8px;
            min-height: 48px;
            font-size: 1rem;
        }
        
        .choices__inner:focus-within {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .choices__list--multiple .choices__item {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            margin: 3px;
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .choices__list--multiple .choices__item.is-highlighted {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
        }
        
        .choices__button {
            border-left: 1px solid rgba(255, 255, 255, 0.3);
            opacity: 1;
            padding: 0 8px;
            margin-left: 8px;
        }
        
        .choices__button:hover {
            opacity: 0.8;
        }
        
        .choices__list--dropdown {
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            margin-top: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .choices__list--dropdown .choices__item--selectable {
            padding: 10px 12px;
        }
        
        .choices__list--dropdown .choices__item--selectable.is-highlighted {
            background: #f3f4f6;
        }
        
        .choices__input {
            background: transparent;
            font-size: 0.95rem;
        }
        
        .choices[data-type*=select-multiple] .choices__button {
            background-image: url("data:image/svg+xml,%3Csvg width='10' height='10' viewBox='0 0 10 10' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1l8 8M9 1L1 9' stroke='white' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        }
        
        /* Hide TinyMCE branding and trial messages */
        .tox-promotion,
        .tox-statusbar__branding,
        .tox-notification--warning,
        .tox-notification--info,
        a[href*="tiny.cloud"],
        a[href*="upgrade"] {
            display: none !important;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <header class="admin-header">
        <div class="admin-header-content">
            <a href="{{ route('admin.dashboard') }}" class="admin-logo">
                <i class="fas fa-chart-line"></i>
                PageNews Admin
            </a>
            <div class="admin-nav">
                <a href="{{ route('home') }}" target="_blank">
                    <i class="fas fa-globe"></i>
                </a>
                <a href="#">
                    <i class="fas fa-bell"></i>
                </a>
                <a href="#">
                    <i class="fas fa-envelope"></i>
                </a>
                <div class="admin-user-info">
                    <span>{{ Auth::user()->name }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="sidebar-category">
                <div class="sidebar-category-title">Ерөнхий</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Хяналтын самбар
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="sidebar-category">
                <div class="sidebar-category-title">Контент</div>
                <ul class="sidebar-menu">
                    @if(Auth::user()->hasPermission('browse_categories'))
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="fas fa-folder"></i>
                            Ангилал
                        </a>
                    </li>
                    @endif
                    @if(Auth::user()->hasPermission('browse_articles'))
                    <li>
                        <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper"></i>
                            Мэдээ
                        </a>
                    </li>
                    @endif
                    @if(Auth::user()->hasPermission('browse_tags'))
                    <li>
                        <a href="{{ route('admin.tags.index') }}" class="{{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            Таг
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
            
            @if(Auth::user()->hasPermission('browse_comments'))
            <div class="sidebar-category">
                <div class="sidebar-category-title">Харилцаа холбоо</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                            <i class="fas fa-comments"></i>
                            Сэтгэгдэл
                        </a>
                    </li>
                </ul>
            </div>
            @endif
            
            @if(Auth::user()->hasPermission('browse_users') || Auth::user()->hasPermission('browse_roles'))
            <div class="sidebar-category">
                <div class="sidebar-category-title">Систем</div>
                <ul class="sidebar-menu">
                    @if(Auth::user()->hasPermission('browse_users'))
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            Хэрэглэгч
                        </a>
                    </li>
                    @endif
                    @if(Auth::user()->hasPermission('browse_roles'))
                    <li>
                        <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                            <i class="fas fa-user-shield"></i>
                            Эрх
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
            @endif
        </aside>
        
        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            
            <div class="content-wrapper">
                @yield('content')
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    @stack('scripts')
</body>
</html>
