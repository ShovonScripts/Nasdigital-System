<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>@yield('title', 'Dashboard') · Nas Digital Command Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    @php
        $adminName = $adminUser?->name ?: 'Administrator';
        $initials = collect(explode(' ', $adminName))
            ->filter()
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('');

        $sections = [
            'admin.dashboard' => ['Dashboard', 'Overview & intelligence', 'i-grid'],
            'admin.features' => ['1st Page', 'Home page hero & content management', 'i-smartphone'],
            'admin.contacts' => ['Contacts', 'Contact form submissions', 'i-envelope'],
            'admin.knowledge' => ['Knowledge Base', 'AI knowledge management', 'i-book'],
            'admin.site-content' => ['2nd Page', 'Details page content management', 'i-globe'],
            'admin.site-settings' => ['Site Settings', 'General & SEO site settings', 'i-settings'],
            'admin.conversations' => ['Conversations', 'AI conversation operations', 'i-chat'],
            'admin.human-requests' => ['Human Requests', 'Human support queue', 'i-headset'],
            'admin.visitors' => ['Visitors', 'Visitor intelligence', 'i-users'],
        ];

        $currentSection = collect($sections)->first(fn ($s, $name) => request()->routeIs($name . '*')) ?? $sections['admin.dashboard'];

        $sectionLanding = [
            'admin.features' => ['admin.features.edit', '1st Page'],
            'admin.contacts' => ['admin.contacts.index', 'Contacts'],
            'admin.knowledge' => ['admin.knowledge.index', 'Knowledge Base'],
            'admin.site-content' => ['admin.site-content.hero', '2nd Page'],
            'admin.site-settings' => ['admin.site-settings.edit', 'Site Settings'],
            'admin.conversations' => ['admin.conversations.index', 'Conversations'],
            'admin.human-requests' => ['admin.human-requests.index', 'Human Requests'],
            'admin.visitors' => ['admin.visitors.index', 'Visitors'],
        ];

        $currentRoute = request()->route()?->getName() ?? 'admin.dashboard';
        $isDashboard = $currentRoute === 'admin.dashboard';
        $landing = collect($sectionLanding)->first(fn ($l, $prefix) => str_starts_with($currentRoute, $prefix));
        $isLanding = $landing !== null && $currentRoute === $landing[0];
        $crumbPage = trim((string) $__env->yieldContent('crumb-page'));
        $crumbCurrent = match (true) {
            $isDashboard => 'Dashboard',
            $crumbPage !== '' => $crumbPage,
            default => $currentSection[0],
        };
    @endphp

    @include('admin.partials.icons')

    <div class="admin-shell">
        <aside class="sidebar" id="sidebar" aria-label="Administration navigation">
            <div class="sidebar__brand">
                <svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2 22 12 12 22 2 12z" fill="none" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 7 17 12 12 17 7 12z" fill="currentColor"/>
                </svg>
                <div>
                    <div class="brand-name">NAS DIGITAL</div>
                    <div class="brand-sub">Command Center</div>
                </div>
            </div>

            <nav class="sidebar__nav">
                <div class="nav-label">Navigator</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-grid"/></svg>
                    <span class="nav-item__label">Dashboard</span>
                </a>

                <div class="nav-group {{ request()->routeIs('admin.features*') ? 'nav-group--open' : '' }}">
                    <button type="button" class="nav-item nav-item--toggle" data-nav-toggle
                        aria-expanded="{{ request()->routeIs('admin.features*') ? 'true' : 'false' }}"
                        aria-controls="featuresMenu">
                        <svg class="icon" aria-hidden="true"><use href="#i-smartphone"/></svg>
                        <span class="nav-item__label">1st Page</span>
                        <i class="fa-solid fa-chevron-down nav-caret" aria-hidden="true"></i>
                    </button>
                    <div class="nav-submenu" id="featuresMenu">
                        <a class="nav-subitem {{ request()->routeIs('admin.features.edit') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.features.edit') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-image"/></svg>Hero</a>
                        <a class="nav-subitem {{ request()->routeIs('admin.features.pills') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.features.pills') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-tag"/></svg>Pills</a>
                        <a class="nav-subitem {{ request()->routeIs('admin.features.cards.*') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.features.cards.index') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-layers"/></svg>Cards</a>
                    </div>
                </div>

                <a href="{{ route('admin.contacts.index') }}"
                   class="nav-item {{ request()->routeIs('admin.contacts*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.contacts*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-envelope"/></svg>
                    <span class="nav-item__label">Contacts</span>
                    @if ($unreadContacts > 0)
                        <span class="nav-badge" title="Unread">{{ $unreadContacts }}</span>
                    @endif
                </a>

                <div class="nav-label nav-label--section">Content</div>
                <div class="nav-group {{ request()->routeIs('admin.site-content*') ? 'nav-group--open' : '' }}">
                    <button type="button" class="nav-item nav-item--toggle" data-nav-toggle
                        aria-expanded="{{ request()->routeIs('admin.site-content*') ? 'true' : 'false' }}"
                        aria-controls="siteContentMenu">
                        <svg class="icon" aria-hidden="true"><use href="#i-globe"/></svg>
                        <span class="nav-item__label">2nd Page</span>
                        <i class="fa-solid fa-chevron-down nav-caret" aria-hidden="true"></i>
                    </button>
                    <div class="nav-submenu" id="siteContentMenu">
                        <a class="nav-subitem {{ request()->routeIs('admin.site-content.hero') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.site-content.hero') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-image"/></svg>Hero &amp; Banner</a>
                        <a class="nav-subitem {{ request()->routeIs('admin.site-content.socials') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.site-content.socials') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-share-2"/></svg>Social Links</a>
                        <a class="nav-subitem {{ request()->routeIs('admin.site-content.coffee') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.site-content.coffee') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-coffee"/></svg>Coffee Support</a>
                        <a class="nav-subitem {{ request()->routeIs('admin.site-content.links.*') ? 'nav-subitem--active' : '' }}"
                           href="{{ route('admin.site-content.links.index') }}"><svg class="icon nav-subitem__icon" aria-hidden="true"><use href="#i-link"/></svg>Link Cards</a>
                    </div>
                </div>
                <a href="{{ route('admin.site-settings.edit') }}"
                   class="nav-item {{ request()->routeIs('admin.site-settings.*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.site-settings.*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-settings"/></svg>
                    <span class="nav-item__label">Site Settings</span>
                </a>
                <a href="{{ route('admin.knowledge.index') }}"
                   class="nav-item {{ request()->routeIs('admin.knowledge.*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.knowledge.*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-book"/></svg>
                    <span class="nav-item__label">Knowledge Base</span>
                </a>

                <div class="nav-label nav-label--section">Operations</div>
                <a href="{{ route('admin.conversations.index') }}"
                   class="nav-item {{ request()->routeIs('admin.conversations.*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.conversations.*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg>
                    <span class="nav-item__label">Conversations</span>
                </a>
                <a href="{{ route('admin.human-requests.index') }}"
                   class="nav-item {{ request()->routeIs('admin.human-requests.*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.human-requests.*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-headset"/></svg>
                    <span class="nav-item__label">Human Requests</span>
                    @if ($pendingHumanRequests > 0)
                        <span class="nav-badge" title="{{ $pendingHumanRequests }} pending">{{ $pendingHumanRequests }}</span>
                    @endif
                </a>

                <div class="nav-label nav-label--section">Analytics</div>
                <a href="{{ route('admin.visitors.index') }}"
                   class="nav-item {{ request()->routeIs('admin.visitors.*') ? 'nav-item--active' : '' }}"
                   aria-current="{{ request()->routeIs('admin.visitors.*') ? 'page' : 'false' }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-users"/></svg>
                    <span class="nav-item__label">Visitors</span>
                </a>
            </nav>

            <div class="sidebar__footer">
                <div class="profile">
                    <div class="avatar" aria-hidden="true">{{ $initials }}</div>
                    <div class="profile__meta">
                        <div class="profile__name">{{ $adminName }}</div>
                        <div class="profile__role">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="overlay" id="sidebarOverlay" aria-hidden="true"></div>

        <div class="admin-main">
            <header class="topbar">
                <button type="button" class="icon-btn sidebar-toggle" id="sidebarToggle" aria-label="Toggle navigation" aria-expanded="false">
                    <svg class="icon" aria-hidden="true"><use href="#i-menu"/></svg>
                </button>

                <nav class="topbar__crumbs" aria-label="Breadcrumb">
                    <ol class="crumb">
                        @unless ($isDashboard)
                            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        @endunless
                        @if (! $isDashboard && ! $isLanding && $landing !== null)
                            <li><a href="{{ route($landing[0]) }}">{{ $landing[1] }}</a></li>
                        @endif
                        <li class="crumb--current" aria-current="page">{{ $crumbCurrent }}</li>
                    </ol>
                </nav>

                <div class="topbar__right">
                    <a href="{{ route('admin.human-requests.index', ['status' => 'pending']) }}"
                       class="icon-btn" title="Pending human requests" aria-label="Pending human requests">
                        <svg class="icon" aria-hidden="true"><use href="#i-bell"/></svg>
                        @if ($pendingHumanRequests > 0)
                            <span class="nav-badge">{{ $pendingHumanRequests }}</span>
                        @endif
                    </a>

                    <div class="topbar__user">
                        <div class="avatar avatar--sm" aria-hidden="true">{{ $initials }}</div>
                        <div class="topbar__user-meta">
                            <span class="topbar__user-name">{{ $adminName }}</span>
                            <span class="topbar__user-role">Administrator</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}" class="topbar__logout">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">
                            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-logout"/></svg>
                            <span class="btn__text">Sign out</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                <div class="page-head">
                    <div>
                        <h1 class="page-title">@yield('page-title', $currentSection[0])</h1>
                        <p class="page-desc">@yield('page-desc', $currentSection[1])</p>
                    </div>
                    <div class="page-head__actions">
                        @yield('header-actions')
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <div class="toast-stack" id="toastStack" aria-live="polite">
        @if (session('success'))
            <div class="toast toast--success" role="status">
                <span class="toast__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg></span>
                <div class="toast__msg">{{ session('success') }}</div>
                <button type="button" class="toast__close" aria-label="Dismiss"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-x"/></svg></button>
            </div>
        @endif
        @if (session('error'))
            <div class="toast toast--error" role="alert">
                <span class="toast__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-alert"/></svg></span>
                <div class="toast__msg">{{ session('error') }}</div>
                <button type="button" class="toast__close" aria-label="Dismiss"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-x"/></svg></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="toast toast--error" role="alert">
                <span class="toast__icon"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-alert"/></svg></span>
                <div class="toast__msg">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
                <button type="button" class="toast__close" aria-label="Dismiss"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-x"/></svg></button>
            </div>
        @endif
    </div>

    <div class="modal-backdrop" id="confirmModal" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
            <div class="modal__icon"><svg class="icon icon--lg" aria-hidden="true"><use href="#i-alert-triangle"/></svg></div>
            <h3 class="modal__title" id="confirmTitle">Confirm action</h3>
            <p class="modal__text" id="confirmText">Are you sure?</p>
            <div class="modal__actions">
                <button type="button" class="btn btn--ghost" data-modal-cancel>Cancel</button>
                <button type="button" class="btn btn--danger" data-modal-confirm>Continue</button>
            </div>
        </div>
    </div>

    <noscript>
        <div style="position:fixed;left:0;right:0;top:0;z-index:200;background:#c97a6a;color:#120c0a;padding:10px 20px;text-align:center;font-size:13px;">
            This admin panel works best with JavaScript enabled.
        </div>
    </noscript>
</body>
</html>