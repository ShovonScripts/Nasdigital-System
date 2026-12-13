<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    private const SORTABLE = ['name', 'email', 'subject', 'is_read', 'created_at'];

    public function index(Request $request): View
    {
        $status = $request->get('status', 'all');
        if (! in_array($status, ['all', 'unread', 'read'], true)) {
            $status = 'all';
        }

        $q = trim((string) $request->get('q', ''));

        $sort = $request->get('sort', 'created_at');
        if (! in_array($sort, self::SORTABLE, true)) {
            $sort = 'created_at';
        }

        $direction = $request->get('direction', $sort === 'created_at' ? 'desc' : 'asc');
        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = $sort === 'created_at' ? 'desc' : 'asc';
        }

        $query = ContactSubmission::query();

        if ($q !== '') {
            $term = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $q);
            $query->where(function ($where) use ($term) {
                $like = '%'.$term.'%';
                $where->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('message', 'like', $like);
            });
        }

        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        }

        $submissions = $query
            ->orderBy($sort, $direction)
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.contacts.index', [
            'submissions' => $submissions,
            'currentStatus' => $status,
            'searchQuery' => $q,
            'currentSort' => $sort,
            'currentDirection' => $direction,
        ]);
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:read,unread,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));

        match ($validated['action']) {
            'read' => ContactSubmission::whereIn('id', $ids)->update(['is_read' => true]),
            'unread' => ContactSubmission::whereIn('id', $ids)->update(['is_read' => false]),
            default => ContactSubmission::whereIn('id', $ids)->delete(),
        };

        $message = match ($validated['action']) {
            'read' => 'Marked '.count($ids).' as read.',
            'unread' => 'Marked '.count($ids).' as unread.',
            'delete' => 'Deleted '.count($ids).' submission(s).',
        };

        return redirect()
            ->route('admin.contacts.index', $request->only(['status', 'q', 'sort', 'direction']))
            ->with('success', $message);
    }

    public function show(ContactSubmission $contact): View
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contacts.show', [
            'contact' => $contact->fresh(),
        ]);
    }

    public function update(ContactSubmission $contact): RedirectResponse
    {
        $contact->update(['is_read' => ! $contact->is_read]);

        return redirect()->back()
            ->with('success', $contact->is_read ? 'Marked as read.' : 'Marked as unread.');
    }

    public function reply(Request $request, ContactSubmission $contact): RedirectResponse
    {
        $validated = $request->validate([
            'reply_subject' => ['required', 'string', 'max:200'],
            'reply_message' => ['required', 'string', 'max:10000'],
        ]);

        try {
            Mail::to($contact->email)->send(
                new ContactReplyMail(
                    $contact->fresh(),
                    $validated['reply_subject'],
                    $validated['reply_message'],
                )
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'The email could not be sent. Please check the mail configuration and try again.');
        }

        $contact->update([
            'reply_subject' => $validated['reply_subject'],
            'reply_message' => $validated['reply_message'],
            'replied_at' => now(),
        ]);

        return back()->with('success', "Reply sent to {$contact->email}.");
    }

    public function destroy(ContactSubmission $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->back()
            ->with('success', 'Contact submission deleted.');
    }
}
