<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->published()
            ->with(['category', 'author', 'tags', 'comments' => function($query) {
                $query->approved()->latest();
            }])
            ->firstOrFail();

        // Increment views
        $article->increment('views');

        $relatedArticles = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(4)
            ->get();
            
        // Most viewed articles in the last month for sidebar
        $latestArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('published_at', '>=', now()->subMonth())
            ->orderBy('views', 'desc')
            ->take(10)
            ->get();

        return view('article', compact('article', 'relatedArticles', 'latestArticles'));
    }

    public function storeComment(Request $request, $slug)
    {
        $article = Article::where('slug', $slug)->published()->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'nullable|email|max:255',
            'comment' => 'required|max:1000',
        ]);

        $validated['is_approved'] = true;

        $article->comments()->create($validated);

        return redirect()->route('article.show', $slug)
            ->with('success', 'Таны сэтгэгдэл амжилттай нэмэгдлээ!');
    }
}
