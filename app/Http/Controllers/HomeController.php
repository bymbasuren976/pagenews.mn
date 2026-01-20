<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured articles for the top section (7 total: 2 left + 1 center + 4 right)
        $featuredArticles = Article::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(8)
            ->get();

        // Get more latest articles for the grid section
        $latestArticles = Article::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(30)
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('home', compact('featuredArticles', 'latestArticles', 'categories'));
    }
}
