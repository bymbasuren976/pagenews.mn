<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        
        // Handle date filtering
        $filter = $request->get('filter', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // Set date range based on filter
        if ($filter === 'week') {
            $startDate = now()->startOfWeek()->format('Y-m-d');
            $endDate = now()->endOfWeek()->format('Y-m-d');
        } elseif ($filter === 'month') {
            $startDate = now()->startOfMonth()->format('Y-m-d');
            $endDate = now()->endOfMonth()->format('Y-m-d');
        } elseif ($filter === 'year') {
            $startDate = now()->startOfYear()->format('Y-m-d');
            $endDate = now()->endOfYear()->format('Y-m-d');
        }
        
        // Build article query with date filter
        $articleQuery = \App\Models\Article::query();
        if ($startDate && $endDate) {
            $articleQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }
        
        // Get statistics
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_articles' => (clone $articleQuery)->count(),
            'total_categories' => \App\Models\Category::count(),
            'total_tags' => \App\Models\Tag::count(),
            'total_views' => (clone $articleQuery)->sum('views'),
            'published_articles' => (clone $articleQuery)->where('is_published', true)->count(),
        ];
        
        // Get user statistics
        $userStatsQuery = \App\Models\User::withCount(['articles' => function($query) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            }
        }]);
        
        $userStats = $userStatsQuery
            ->having('articles_count', '>', 0)
            ->orderBy('articles_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function($user) use ($startDate, $endDate) {
                $viewsQuery = \App\Models\Article::where('author_id', $user->id);
                if ($startDate && $endDate) {
                    $viewsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                }
                $totalViews = $viewsQuery->sum('views');
                $averageViews = $user->articles_count > 0 ? round($totalViews / $user->articles_count, 1) : 0;
                
                return [
                    'name' => $user->name,
                    'avatar' => $user->avatar,
                    'articles_count' => $user->articles_count,
                    'total_views' => $totalViews,
                    'average_views' => $averageViews
                ];
            });
        
        // Get top articles by views
        $topArticlesQuery = \App\Models\Article::with(['author', 'category']);
        if ($startDate && $endDate) {
            $topArticlesQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }
        $topArticles = $topArticlesQuery->orderBy('views', 'desc')->limit(10)->get();
        
        // Get articles views by author
        $authorViewsQuery = \App\Models\User::withCount(['articles' => function($query) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            }
        }]);
        
        $dateCondition = '';
        if ($startDate && $endDate) {
            $dateCondition = " AND created_at BETWEEN '{$startDate} 00:00:00' AND '{$endDate} 23:59:59'";
        }
        
        $authorViews = $authorViewsQuery
            ->having('articles_count', '>', 0)
            ->orderByDesc(\DB::raw("(SELECT SUM(views) FROM articles WHERE articles.author_id = users.id{$dateCondition})"))
            ->limit(10)
            ->get()
            ->map(function($user) use ($startDate, $endDate) {
                $viewsQuery = \App\Models\Article::where('author_id', $user->id);
                if ($startDate && $endDate) {
                    $viewsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                }
                return [
                    'name' => $user->name,
                    'avatar' => $user->avatar,
                    'articles_count' => $user->articles_count,
                    'total_views' => $viewsQuery->sum('views')
                ];
            });
        
        // Get top commented articles
        $topCommentedQuery = \App\Models\Article::withCount('comments')->with(['author', 'category']);
        if ($startDate && $endDate) {
            $topCommentedQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }
        $topCommentedArticles = $topCommentedQuery->having('comments_count', '>', 0)
            ->orderBy('comments_count', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact('user', 'stats', 'userStats', 'topArticles', 'authorViews', 'topCommentedArticles'));
    }
    
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }
    
    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Check if user has a role assigned
            if (Auth::user()->role_id) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            Auth::logout();
            return back()->withErrors([
                'email' => 'Танд админ эрх олгогдоогүй байна.',
            ])->onlyInput('email');
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    
    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}
