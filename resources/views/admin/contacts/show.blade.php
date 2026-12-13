@extends('admin.layouts.app')

@section('title', 'Contact: '.$contact->subject)
@section('crumb-page', 'Contact Message')

@php
    $initials = collect(explode(' ', $contact->name))
        ->filter()
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->take(2)
        ->implode('');

    $prefillSubject = old('reply_subject', $contact->defaultReplySubject());
    $prefillMessage = old('reply_message', $contact->defaultReplyMessage());
    $msgLength = mb_strlen($prefillMessage);
@endphp

@section('header-actions')
    <div style="display:flex;gap:10px;align-items:center;">
        <a class="btn btn--ghost" href="{{ route('admin.contacts.index') }}">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-left"/></svg>
            All Contacts
        </a>
        <form method="POST" action="{{ route('admin.contacts.update', $contact) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn--secondary">
                <svg class="icon icon--sm" aria-hidden="true"><use href="{{ $contact->is_read ? '#i-mail' : '#i-check' }}"/></svg>
                {{ $contact->is_read ? 'Mark Unread' : 'Mark Read' }}
            </button>
        </form>
        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
              data-confirm="This contact submission will be permanently deleted."
              data-confirm-title="Delete submission?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger btn--ghost">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-trash"/></svg>
                Delete
            </button>
        </form>
    </div>
@endsection

@section('content')
    <!-- SENDER HERO -->
    <div class="card">
        <div class="profile-hero">
            <div class="profile-hero__avatar" aria-hidden="true">{{ $initials }}</div>
            <div style="flex:1;min-width:0;">
                <div class="profile-hero__name">{{ $contact->subject }}</div>
                <div class="profile-hero__sub">
                    From <strong>{{ $contact->name }}</strong> · {{ $contact->email }}
                    · #{{ str_pad((string) $contact->id, 4, '0', STR_PAD_LEFT) }} · {{ $contact->created_at->format('M j, Y · H:i') }}
                </div>
            </div>
            <div style="text-align:right;display:flex;flex-direction:column;gap:8px;align-items:flex-end;">
                <span class="badge {{ $contact->hasReplied() ? 'badge--green' : 'badge--amber' }}">
                    {{ $contact->hasReplied() ? 'REPLIED' : 'PENDING REPLY' }}
                </span>
                <span class="badge {{ $contact->is_read ? 'badge--gray' : 'badge--gold' }}">
                    {{ $contact->is_read ? 'READ' : 'UNREAD' }}
                </span>
            </div>
        </div>
    </div>

    <!-- MESSAGE -->
    <div class="card">
        <div class="card__head">
            <div class="card__title">Message</div>
            <a class="btn btn--ghost btn--sm" href="mailto:{{ $contact->email }}?subject={{ rawurlencode($contact->defaultReplySubject()) }}">
                <svg class="icon icon--sm" aria-hidden="true"><use href="#i-send"/></svg>
                Open in Mail App
            </a>
        </div>
        <div class="card__body">
            <div style="font-size:14px;line-height:1.8;color:#cfc8ba;white-space:pre-wrap;">{{ e($contact->message) }}</div>
        </div>
    </div>

    <!-- SUBMISSION DETAILS -->
    <div class="card">
        <div class="card__head">
            <div class="card__title">Submission Details</div>
        </div>
        <div class="card__body">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-item__k">Contact Email</div>
                    <div class="meta-item__v">{{ $contact->email }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Submitted</div>
                    <div class="meta-item__v">{{ $contact->created_at->format('M j, Y · H:i') }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">IP Address</div>
                    <div class="meta-item__v">{{ $contact->ip_address ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">User Agent</div>
                    <div class="meta-item__v" style="word-break:break-all;font-size:11px;">{{ \Illuminate\Support\Str::limit($contact->user_agent, 90) ?: '—' }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Last Activity</div>
                    <div class="meta-item__v">{{ $contact->updated_at->format('M j, Y · H:i') }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-item__k">Reply Sent</div>
                    <div class="meta-item__v">{{ $contact->hasReplied() ? $contact->replied_at->format('M j, Y · H:i') : '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- REPLY VIA EMAIL -->
    <div class="card">
        <div class="card__head">
            <div>
                <div class="card__title">Reply via Email</div>
                @if ($contact->hasReplied())
                    <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Last reply sent {{ $contact->replied_at->format('M j, Y · H:i') }} · sending again replaces the record below.</div>
                @else
                    <div class="sub" style="margin-top:4px;font-size:12px;color:#7f786b;">Respond to {{ $contact->name }} directly — a branded HTML email will be sent from {{ config('mail.from.address') }}.</div>
                @endif
            </div>
            <span class="badge {{ $contact->hasReplied() ? 'badge--green' : 'badge--amber' }}">
                {{ $contact->hasReplied() ? 'REPLIED' : 'AWAITING REPLY' }}
            </span>
        </div>

        <div class="card__body">
            <!-- Last sent reply history -->
            @if ($contact->hasReplied())
                <details open style="margin-bottom:22px;">
                    <summary style="cursor:pointer;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#8fc79f;margin-bottom:10px;display:flex;align-items:center;gap:6px;">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-clock"/></svg>
                        View last sent reply — "{{ e($contact->reply_subject) }}"
                    </summary>
                    <div style="background:rgba(120,190,140,0.05);border:1px solid rgba(120,190,140,0.25);border-left:3px solid #78be8c;border-radius:10px;padding:16px 18px;">
                        <div style="font-size:13px;line-height:1.75;color:#cfc8ba;white-space:pre-wrap;">{{ e($contact->reply_message) }}</div>
                    </div>
                </details>
            @endif

            <form method="POST" action="{{ route('admin.contacts.reply', $contact) }}" id="reply-form">
                @csrf

                <div class="field">
                    <label class="field__label" for="reply-subject">Subject</label>
                    <input class="input" id="reply-subject" type="text" name="reply_subject"
                           value="{{ $prefillSubject }}" required maxlength="200"
                           placeholder="Subject of your reply">
                </div>

                <div class="field">
                    <label class="field__label" for="reply-message">Message</label>
                    <textarea class="textarea" id="reply-message" name="reply_message"
                              required maxlength="10000" rows="10"
                              placeholder="Write your reply...">{{ $prefillMessage }}</textarea>
                    <div class="field__hint" style="display:flex;justify-content:space-between;gap:12px;">
                        <span>Delivered as a branded HTML email signed "Mr. Nasir · Nas Digital".</span>
                        <span id="reply-counter" style="font-variant-numeric:tabular-nums;">{{ number_format($msgLength) }} / 10,000</span>
                    </div>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button class="btn btn--primary" type="submit">
                        <svg class="icon icon--sm" aria-hidden="true"><use href="#i-send"/></svg>
                        {{ $contact->hasReplied() ? 'Send Another Reply' : 'Send Reply' }}
                    </button>
                    <a class="btn btn--ghost" href="{{ route('admin.contacts.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var message = document.getElementById('reply-message');
            var counter = document.getElementById('reply-counter');
            var form = document.getElementById('reply-form');
            if (!message || !counter || !form) return;

            var MAX = 10000;
            var update = function () {
                var len = message.value.length;
                counter.textContent = len.toLocaleString() + ' / ' + MAX.toLocaleString();
                counter.style.color = len > MAX * 0.9 ? '#d9a05b' : '';
            };

            message.addEventListener('input', update);
            update();
        })();
    </script>
@endsection

