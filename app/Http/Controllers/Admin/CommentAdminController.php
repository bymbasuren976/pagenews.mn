<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentAdminController extends Controller
{
    /**
     * Display a listing of comments
     */
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('browse_comments'), 403, 'Танд энэ хуудсыг харах эрх байхгүй байна.');
        
        $comments = Comment::with(['article'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.comments.index', compact('comments'));
    }
    
    /**
     * Toggle comment visibility
     */
    public function toggleApproval(Comment $comment)
    {
        abort_unless(Auth::user()->hasPermission('edit_comments'), 403, 'Танд сэтгэгдэл засварлах эрх байхгүй байна.');
        
        $comment->update([
            'is_approved' => !$comment->is_approved
        ]);
        
        $status = $comment->is_approved ? 'харагдах' : 'нуугдах';
        
        return redirect()->route('admin.comments.index')
            ->with('success', "Сэтгэгдэл {$status} болсон!");
    }
    
    /**
     * Remove the specified comment
     */
    public function destroy(Comment $comment)
    {
        abort_unless(Auth::user()->hasPermission('delete_comments'), 403, 'Танд сэтгэгдэл устгах эрх байхгүй байна.');
        
        $comment->delete();
        
        return redirect()->route('admin.comments.index')
            ->with('success', 'Сэтгэгдэл амжилттай устгагдлав!');
    }
}
