<?php

namespace App\Http\Controllers\backend;

use App\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        // Không dùng select() để tự động lấy tất cả các cột có trong DB, tránh lỗi thiếu cột
        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            // Tìm theo tên, điện thoại hoặc email
            $query->where('name', 'like', '%' . $request->input('keyword') . '%')
                  ->orWhere('phone', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $orders = $query->paginate(10);
        
        return view('backend.order.index', compact('orders'));
    }

    public function trash(Request $request)
    {
        $query = Order::onlyTrashed();
        $query->orderBy('created_at', 'desc');
        $orders = $query->paginate(10);

        return view('backend.order.trash', compact('orders'));
    }
}