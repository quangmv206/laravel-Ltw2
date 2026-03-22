<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        $query->select('id', 'name', 'email', 'phone', 'roles', 'created_at');

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%')
                  ->orWhere('email', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $users = $query->paginate(10);
        
        return view('backend.user.index', compact('users'));
    }

    public function trash(Request $request)
    {
        $query = User::onlyTrashed();
        $query->select('id', 'name', 'email', 'phone', 'roles', 'created_at');

        $query->orderBy('created_at', 'desc');
        $users = $query->paginate(10);

        return view('backend.user.trash', compact('users'));
    }
}