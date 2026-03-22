<?php

namespace App\Http\Controllers\backend;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Hàm hiển thị danh sách Danh mục
    public function index(Request $request)
    {
        $query = Category::query();
        
        // Lấy các cột cần thiết của bảng Category
        $query->select('id', 'name', 'image', 'slug', 'sort_order', 'created_at');

        // Tìm kiếm theo tên danh mục
        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        // Sắp xếp mới nhất lên đầu
        $query->orderBy('created_at', 'desc');

        // Phân trang
        $categories = $query->paginate(10);
        
        return view('backend.category.index', compact('categories'));
    }

    // Hàm hiển thị thùng rác Danh mục
    public function trash(Request $request)
    {
        // Chỉ lấy các danh mục đã bị xóa mềm
        $query = Category::onlyTrashed();
        $query->select('id', 'name', 'image', 'slug', 'sort_order', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $categories = $query->paginate(10);

        return view('backend.category.trash', compact('categories'));
    }
}