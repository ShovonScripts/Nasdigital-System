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
        $totalVisitors = Visitor::count();
        $todayVisitors = Visitor::whereDate('first_visit', today())->count();
        $totalConversations = Conversation::count();
        $totalMessages = Message::count();
        $pendingRequests = HumanRequest::where('status', 'pending')->count();

        $recentConversations = Conversation::with('visitor')
            ->latest('started_at')
            ->limit(8)
            ->get();

        $recentRequests = HumanRequest::with('visitor')
            ->latest('requested_at')
            ->limit(8)
            ->get();

        $visitors30 = Visitor::where('first_visit', '>=', now()->subDays(30)->startOfDay())->count();
        $visitorsPrev30 = Visitor::whereBetween('first_visit', [
            now()->subDays(60)->startOfDay(),
            now()->subDays(30)->startOfDay(),
        ])->count();

        $conversations30 = Conversation::where('started_at', '>=', now()->subDays(30)->startOfDay())->count();
        $conversationsPrev30 = Conversation::whereBetween('started_at', [
            now()->subDays(60)->startOfDay(),
            now()->subDays(30)->startOfDay(),
        ])->count();

        $messages30 = Message::where('created_at', '>=', now()->subDays(30)->startOfDay())->count();
        $messagesPrev30 = Message::whereBetween('created_at', [
            now()->subDays(60)->startOfDay(),
            now()->subDays(30)->startOfDay(),
        ])->count();

        $yesterdayVisitors = Visitor::whereDate('first_visit', now()->subDay())->count();

        $humanAssisted = Conversation::where('status', 'human_requested')->count();

        return view('admin.dashboard', [
            'totalVisitors' => $totalVisitors,
            'todayVisitors' => $todayVisitors,
            'totalConversations' => $totalConversations,
            'totalMessages' => $totalMessages,
            'pendingRequests' => $pendingRequests,
            'recentConversations' => $recentConversations,
            'recentRequests' => $recentRequests,

            'avgMessagesPerConversation' => $totalConversations > 0
                ? round($totalMessages / $totalConversations, 1)
                : 0,
            'escalationRate' => $totalConversations > 0
                ? round(($humanAssisted / $totalConversations) * 100, 1)
                : 0,
            'humanAssisted' => $humanAssisted,
            'aiOnlyConversations' => $totalConversations - $humanAssisted,

            'kpis' => [
                'visitors' => $this->trend($visitors30, $visitorsPrev30),
                'today' => $this->trend($todayVisitors, $yesterdayVisitors),
                'conversations' => $this->trend($conversations30, $conversationsPrev30),
                'messages' => $this->trend($messages30, $messagesPrev30),
            ],

            'chartRanges' => [
                7 => $this->chartSeries(7),
                30 => $this->chartSeries(30),
                90 => $this->chartSeries(90),
            ],
        ]);
    }

    private function trend(int $current, int $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function chartSeries(int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $visitors = Visitor::where('first_visit', '>=', $start)
            ->selectRaw('DATE(first_visit) as day, COUNT(*) as c')
            ->groupBy('day')
            ->pluck('c', 'day');

        $conversations = Conversation::where('started_at', '>=', $start)
            ->selectRaw('DATE(started_at) as day, COUNT(*) as c')
            ->groupBy('day')
            ->pluck('c', 'day');

        $points = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $points[] = [
                'label' => now()->parse($date)->format('M j'),
                'visitors' => (int) ($visitors[$date] ?? 0),
                'conversations' => (int) ($conversations[$date] ?? 0),
            ];
        }

        return $points;
    }
}
