<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TagAdminController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_tags'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $tags = Tag::withCount('articles')->orderBy('name')->paginate(20);
        return view('admin.tags.index', compact('tags'));
    }
    
    public function create()
    {
        abort_unless(Auth::user()->hasPermission('add_tags'), 403, 'Танд таг нэмэх эрх байхгүй байна.');
        
        return view('admin.tags.create');
    }
    
    public function store(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('add_tags'), 403, 'Танд таг нэмэх эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255',
        ]);
        
        $validated['slug'] = Str::slug($validated['name']);
        
        Tag::create($validated);
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Таг амжилттай нэмэгдлээ!');
    }
    
    public function edit(Tag $tag)
    {
        abort_unless(Auth::user()->hasPermission('edit_tags'), 403, 'Танд таг засварлах эрх байхгүй байна.');
        
        return view('admin.tags.edit', compact('tag'));
    }
    
    public function update(Request $request, Tag $tag)
    {
        abort_unless(Auth::user()->hasPermission('edit_tags'), 403, 'Танд таг засварлах эрх байхгүй байна.');
        
        $validated = $request->validate([
            'name' => 'required|max:255',
        ]);
        
        $validated['slug'] = Str::slug($validated['name']);
        
        $tag->update($validated);
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Таг амжилттай шинэчлэгдлээ!');
    }
    
    public function destroy(Tag $tag)
    {
        abort_unless(Auth::user()->hasPermission('delete_tags'), 403, 'Танд таг устгах эрх байхгүй байна.');
        
        $tag->articles()->detach();
        $tag->delete();
        
        return redirect()->route('admin.tags.index')
            ->with('success', 'Таг амжилттай устгагдлав!');
    }
}
