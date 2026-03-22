<?php

namespace App\Http\Controllers\backend;

use App\Models\Contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->has('keyword') && !empty($request->input('keyword'))) {
            $query->where('name', 'like', '%' . $request->input('keyword') . '%')
                  ->orWhere('email', 'like', '%' . $request->input('keyword') . '%');
        }

        $query->orderBy('created_at', 'desc');
        $contacts = $query->paginate(10);
        
        return view('backend.contact.index', compact('contacts'));
    }

    public function trash(Request $request)
    {
        $query = Contact::onlyTrashed();
        $query->orderBy('created_at', 'desc');
        $contacts = $query->paginate(10);

        return view('backend.contact.trash', compact('contacts'));
    }
}