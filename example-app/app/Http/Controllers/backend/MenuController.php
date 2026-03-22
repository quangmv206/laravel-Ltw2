<?php

namespace App\Http\Controllers\backend;

use App\Models\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();
        // Phiên bản an toàn: Chỉ lấy id, name, link và ngày tạo để tránh lỗi thiếu cột
        $query->select('id', 'name', 'link', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $menus = $query->paginate(10);
        
        return view('backend.menu.index', compact('menus'));
    }

    public function trash(Request $request)
    {
        $query = Menu::onlyTrashed();
        $query->select('id', 'name', 'link', 'created_at');

        $query->orderBy('created_at', 'desc');
        $menus = $query->paginate(10);

        return view('backend.menu.trash', compact('menus'));
    }
}