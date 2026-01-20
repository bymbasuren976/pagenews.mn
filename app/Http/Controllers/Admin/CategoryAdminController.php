<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_categories'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        // Get parent categories with their children
        $parentCategories = Category::with(['children' => function($query) {
            $query->orderBy('order');
        }])
        ->whereNull('parent_id')
        ->orderBy('order')
        ->get();
        
        return view('admin.categories.index', compact('parentCategories'));
    }
    
    public function create()
    {
        abort_unless(Auth::user()->hasPermission('add_categories'), 403, 'Танд ангилал нэмэх эрх байхгүй байна.');
        
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('admin.categories.create', compact('parentCategories'));
    }
    
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('add_categories'), 403, 'Танд ангилал нэмэх эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255|unique:categories,name',
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'template' => 'nullable|in:default,sport,business,magazine,grid,health,news',
            'color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);
        
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        $validated['template'] = $request->input('template', 'default');
        $validated['color'] = $request->input('color', '#bb1919');
        
        Category::create($validated);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Ангилал амжилттай нэмэгдлээ!');
    }
    
    public function edit(Category $category)
    {
        abort_unless(Auth::user()->hasPermission('edit_categories'), 403, 'Танд ангилал засварлах эрх байхгүй байна.');
        
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }
    
    public function update(Request $request, Category $category)
    {
        abort_unless(Auth::user()->hasPermission('edit_categories'), 403, 'Танд ангилал засварлах эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'template' => 'nullable|in:default,sport,business,magazine,grid,health,news',
            'color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);
        
        // Prevent category from being its own parent
        if ($validated['parent_id'] == $category->id) {
            return back()->with('error', 'Ангилал өөрийгөө эцэг ангилал болгож чадахгүй!');
        }
        
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');
        $validated['template'] = $request->input('template', 'default');
        $validated['color'] = $request->input('color', '#bb1919');
        
        $category->update($validated);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Ангилал амжилттай шинэчлэгдлээ!');
    }
    
    public function destroy(Category $category)
    {
        abort_unless(Auth::user()->hasPermission('delete_categories'), 403, 'Танд ангилал устгах эрх байхгүй байна.');
        
        if ($category->articles()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Энэ ангилалд холбогдсон мэдээ байгаа тул устгах боломжгүй!');
        }
        
        $category->delete();
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Ангилал амжилттай устгагдлав!');
    }
    
    public function reorder(Request $request)
    {
        $order = $request->input('order');
        
        foreach ($order as $item) {
            Category::where('id', $item['id'])->update(['order' => $item['order']]);
        }
        
        return response()->json(['success' => true]);
    }
}
