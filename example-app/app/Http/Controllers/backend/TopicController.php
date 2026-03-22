<?php

namespace App\Http\Controllers\backend;

use App\Models\Topic;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $query = Topic::query();
        $query->select('id', 'name', 'slug', 'sort_order', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $topics = $query->paginate(10);
        
        return view('backend.topic.index', compact('topics'));
    }

    public function trash(Request $request)
    {
        $query = Topic::onlyTrashed();
        $query->select('id', 'name', 'slug', 'sort_order', 'created_at');

        $query->orderBy('created_at', 'desc');
        $topics = $query->paginate(10);

        return view('backend.topic.trash', compact('topics'));
    }
}