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

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('session_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('country')) {
            $query->where('country', $request->string('country'));
        }

        if ($request->filled('device')) {
            $query->where('device', $request->string('device'));
        }

        if ($request->filled('browser')) {
            $query->where('browser', $request->string('browser'));
        }

        if ($request->filled('os')) {
            $query->where('os', $request->string('os'));
        }

        $visitors = $query->latest('last_visit')->paginate(20)->withQueryString();

        $countries = Visitor::query()->whereNotNull('country')->distinct()->orderBy('country')->pluck('country');
        $devices = Visitor::query()->whereNotNull('device')->distinct()->orderBy('device')->pluck('device');
        $browsers = Visitor::query()->whereNotNull('browser')->distinct()->orderBy('browser')->pluck('browser');
        $oses = Visitor::query()->whereNotNull('os')->distinct()->orderBy('os')->pluck('os');

        return view('admin.visitors.index', compact('visitors', 'countries', 'devices', 'browsers', 'oses'));
    }

    public function show(Visitor $visitor): View
    {
        $visitor->load('conversations.messages');

        return view('admin.visitors.show', compact('visitor'));
    }
}
