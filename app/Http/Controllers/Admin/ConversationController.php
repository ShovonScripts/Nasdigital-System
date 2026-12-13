<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Conversation::with('visitor')->latest('started_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $conversations = $query->paginate(20)->withQueryString();

        return view('admin.conversations.index', compact('conversations'));
    }

    public function show(Conversation $conversation): View
    {
        $conversation->load('visitor', 'messages');

        return view('admin.conversations.show', compact('conversation'));
    }
}
