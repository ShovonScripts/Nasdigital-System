<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\HumanRequest;
use App\Models\Message;
use App\Models\Visitor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalVisitors' => Visitor::count(),
            'totalConversations' => Conversation::count(),
            'totalMessages' => Message::count(),
            'pendingRequests' => HumanRequest::where('status', 'pending')->count(),
            'todayVisitors' => Visitor::whereDate('first_visit', today())->count(),
            'recentConversations' => Conversation::with('visitor')->latest('started_at')->limit(8)->get(),
            'recentRequests' => HumanRequest::with('visitor')->latest('requested_at')->limit(8)->get(),
        ]);
    }
}