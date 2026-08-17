<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Visitor::query();

        if ($search = $request->string('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('session_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $visitors = $query->latest('last_visit')->paginate(20)->withQueryString();

        return view('admin.visitors.index', compact('visitors'));
    }

    public function show(Visitor $visitor): View
    {
        $visitor->load('conversations.messages');

        return view('admin.visitors.show', compact('visitor'));
    }
}