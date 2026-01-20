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
    public function index(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('browse_articles'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $query = Article::with(['category.parent', 'author', 'tags']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('excerpt', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by parent category
        if ($request->filled('parent_category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('parent_id', $request->parent_category)
                  ->orWhere('id', $request->parent_category);
            });
        }
        
        // Filter by subcategory
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }
        
        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Filter by author
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }
        
        // Filter by tags
        if ($request->filled('tags')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->whereIn('tags.id', $request->tags);
            });
        }
        
        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        switch ($sortField) {
            case 'title':
                $query->orderBy('title', $sortDirection);
                break;
            case 'author':
                $query->join('users', 'articles.author_id', '=', 'users.id')
                      ->orderBy('users.name', $sortDirection)
                      ->select('articles.*');
                break;
            case 'views':
                $query->orderBy('views', $sortDirection);
                break;
            case 'status':
                $query->orderBy('is_published', $sortDirection);
                break;
            case 'featured':
                $query->orderBy('is_featured', $sortDirection);
                break;
            default:
                $query->orderBy('created_at', $sortDirection);
                break;
        }
        
        $articles = $query->paginate(15)
            ->withQueryString();
        
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $authors = \App\Models\User::whereHas('articles')->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        
        return view('admin.articles.index', compact('articles', 'parentCategories', 'categories', 'authors', 'tags'));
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
