<?php

namespace App\Http\Controllers\backend;

use App\Models\Banner;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $query = Banner::query();
        $query->select('id', 'name', 'image', 'link', 'position', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $banners = $query->paginate(10);
        
        return view('backend.banner.index', compact('banners'));
    }

    public function trash(Request $request)
    {
        $query = Banner::onlyTrashed();
        $query->select('id', 'name', 'image', 'link', 'position', 'created_at');

        $query->orderBy('created_at', 'desc');
        $banners = $query->paginate(10);

        return view('backend.banner.trash', compact('banners'));
    }
}