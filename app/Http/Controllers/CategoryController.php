<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['children', 'parent'])
            ->firstOrFail();

        // If this is a child category, get parent with children for navigation
        $parentCategory = $category->parent_id ? $category->parent : $category;
        if ($parentCategory) {
            $parentCategory->load('children');
        }

        $articles = $category->articles()
            ->published()
            ->with(['author'])
            ->latest('published_at')
            ->paginate(12);

        // Use the template specified in the category settings
        $viewName = 'categories.' . ($category->template ?? 'default');
        if (!view()->exists($viewName)) {
            $viewName = 'categories.default'; // fallback to default template
        }

        return view($viewName, compact('category', 'articles', 'parentCategory'));
    }
}
