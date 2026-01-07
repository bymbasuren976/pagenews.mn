<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleAdminController extends Controller
{
    /**
     * Display a listing of articles
     */
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_articles'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $articles = Article::with(['category', 'author', 'tags'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.articles.index', compact('articles'));
    }
    
    /**
     * Show the form for creating a new article
     */
    public function create()
    {
        abort_unless(Auth::user()->hasPermission('add_articles'), 403, 'Танд мэдээ нэмэх эрх байхгүй байна.');
        
        $parentCategories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('name')
            ->get();
        $tags = Tag::orderBy('name')->get();
        
        return view('admin.articles.create', compact('parentCategories', 'tags'));
    }
    
    /**
     * Store a newly created article
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('add_articles'), 403, 'Танд мэдээ нэмэх эрх байхгүй байна.');
        
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'content' => 'required',
            'parent_category_id' => 'required|exists:categories,id',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'tags' => 'array',
        ]);
        
        // If child category is selected, use it; otherwise use parent category
        $finalCategoryId = $validated['category_id'] ?? $validated['parent_category_id'];
        
        $validated['slug'] = Str::slug($validated['title']);
        $validated['author_id'] = Auth::id();
        $validated['category_id'] = $finalCategoryId;
        
        // Remove parent_category_id from validated data as it's not in articles table
        unset($validated['parent_category_id']);
        
        // Handle file upload
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('articles', $filename, 'public');
            $validated['featured_image'] = $path;
        }
        
        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = now();
        }
        
        $article = Article::create($validated);
        
        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }
        
        return redirect()->route('admin.articles.index')
            ->with('success', 'Мэдээ амжилттай нэмэгдлээ!');
    }
    
    /**
     * Show the form for editing the specified article
     */
    public function edit(Article $article)
    {
        abort_unless(Auth::user()->hasPermission('edit_articles'), 403, 'Танд мэдээ засварлах эрх байхгүй байна.');
        
        $parentCategories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('name')
            ->get();
        $tags = Tag::orderBy('name')->get();
        
        // Determine parent and child category
        $selectedParentId = null;
        $selectedChildId = null;
        
        if ($article->category) {
            if ($article->category->parent_id) {
                $selectedParentId = $article->category->parent_id;
                $selectedChildId = $article->category_id;
            } else {
                $selectedParentId = $article->category_id;
            }
        }
        
        return view('admin.articles.edit', compact('article', 'parentCategories', 'tags', 'selectedParentId', 'selectedChildId'));
    }
    
    /**
     * Update the specified article
     */
    public function update(Request $request, Article $article)
    {
        abort_unless(Auth::user()->hasPermission('edit_articles'), 403, 'Танд мэдээ засварлах эрх байхгүй байна.');
        
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'content' => 'required',
            'parent_category_id' => 'required|exists:categories,id',
            'category_id' => 'nullable|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'tags' => 'array',
        ]);
        
        // If child category is selected, use it; otherwise use parent category
        $finalCategoryId = $validated['category_id'] ?? $validated['parent_category_id'];
        
        $validated['slug'] = Str::slug($validated['title']);
        $validated['category_id'] = $finalCategoryId;
        
        // Remove parent_category_id from validated data
        unset($validated['parent_category_id']);
        
        // Handle file upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($article->featured_image && \Storage::disk('public')->exists($article->featured_image)) {
                \Storage::disk('public')->delete($article->featured_image);
            }
            
            $file = $request->file('featured_image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('articles', $filename, 'public');
            $validated['featured_image'] = $path;
        }
        
        if (($validated['is_published'] ?? false) && !$article->published_at) {
            $validated['published_at'] = now();
        }
        
        $article->update($validated);
        
        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }
        
        return redirect()->route('admin.articles.index')
            ->with('success', 'Мэдээ амжилттай шинэчлэгдлээ!');
    }
    
    /**
     * Remove the specified article
     */
    public function destroy(Article $article)
    {
        abort_unless(Auth::user()->hasPermission('delete_articles'), 403, 'Танд мэдээ устгах эрх байхгүй байна.');
        
        $article->tags()->detach();
        $article->delete();
        
        return redirect()->route('admin.articles.index')
            ->with('success', 'Мэдээ амжилттай устгагдлав!');
    }
}
