<?php

namespace App\Http\Controllers\backend;

use App\Models\Brand;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::query();
        $query->select('id', 'name', 'image', 'slug', 'sort_order', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $brands = $query->paginate(10);
        
        return view('backend.brand.index', compact('brands'));
    }

    public function trash(Request $request)
    {
        $query = Brand::onlyTrashed();
        $query->select('id', 'name', 'image', 'slug', 'sort_order', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $brands = $query->paginate(10);

        return view('backend.brand.trash', compact('brands'));
    }
}