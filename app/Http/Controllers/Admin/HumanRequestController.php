<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HumanRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HumanRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = HumanRequest::with('visitor', 'conversation')->latest('requested_at');

        if ($request->filled('status')) {
            $status = (string) $request->string('status');
            if (in_array($status, ['pending', 'contacted', 'resolved'], true)) {
                $query->where('status', $status);
            }
        }

        $requests = $query->paginate(20)->withQueryString();

        return view('admin.human-requests.index', compact('requests'));
    }

    public function update(Request $request, HumanRequest $humanRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,contacted,resolved'],
        ]);

        $humanRequest->update([
            'status' => $data['status'],
            'contacted_at' => $data['status'] === 'contacted' ? now() : $humanRequest->contacted_at,
        ]);

        return back()->with('success', 'Human request marked as '.$data['status'].'.');
    }
}
