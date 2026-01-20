<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Article;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function show($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        
        $articles = Article::published()
            ->whereHas('tags', function($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->paginate(12);
        
        return view('tag', compact('tag', 'articles'));
    }
}
