<?php

namespace App\Http\Controllers\backend;

use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();
        // Lấy danh sách bài viết kèm hình ảnh và tiêu đề
        $query->select('id', 'title', 'image', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('title', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $posts = $query->paginate(10);
        
        return view('backend.post.index', compact('posts'));
    }

    public function trash(Request $request)
    {
        $query = Post::onlyTrashed();
        $query->select('id', 'title', 'image', 'created_at');

        $query->orderBy('created_at', 'desc');
        $posts = $query->paginate(10);

        return view('backend.post.trash', compact('posts'));
    }
}