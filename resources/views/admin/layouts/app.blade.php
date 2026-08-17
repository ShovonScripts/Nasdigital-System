<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Nas Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0a0a0a;
            color: #e5e5e5;
            min-height: 100vh;
        }
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 230px;
            background: #111;
            border-right: 1px solid rgba(255,255,255,.06);
            padding: 22px 14px;
            flex-shrink: 0;
        }
        .brand {
            font-size: 1.05rem;
            font-weight: 700;
            color: #e8d48b;
            letter-spacing: .5px;
            padding: 0 10px 18px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            margin-bottom: 14px;
        }
        .brand small { display: block; color: #6b6055; font-weight: 400; font-size: .72rem; margin-top: 2px; }
        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #b8a98a;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all .2s;
        }
        .nav a:hover { background: rgba(201,162,39,.08); color: #e8d48b; }
        .nav a.active { background: rgba(201,162,39,.14); color: #e8d48b; }
        .nav a .badge {
            margin-left: auto;
            background: #c9a227;
            color: #050505;
            font-size: .7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 99px;
        }
        .main { flex: 1; padding: 26px 30px; min-width: 0; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .topbar h1 { font-size: 1.35rem; color: #f5f0e0; font-weight: 700; }
        .topbar .user { font-size: .85rem; color: #6b6055; }
        .topbar form { display: inline; }
        .btn-logout {
            margin-left: 12px;
            background: transparent;
            border: 1px solid rgba(239,68,68,.4);
            color: #f87171;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: .8rem;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.1); }
        .card {
            background: #111;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat { background: #111; border: 1px solid rgba(255,255,255,.06); border-radius: 14px; padding: 18px; }
        .stat .num { font-size: 1.7rem; font-weight: 700; color: #e8d48b; }
        .stat .lbl { font-size: .78rem; color: #6b6055; margin-top: 4px; text-transform: uppercase; letter-spacing: .5px; }
        table { width: 100%; border-collapse: collapse; font-size: .86rem; }
        th { text-align: left; color: #6b6055; font-size: .74rem; text-transform: uppercase; letter-spacing: .5px; padding: 10px 12px; border-bottom: 1px solid rgba(255,255,255,.08); }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,.05); color: #b8a98a; vertical-align: top; }
        tr:hover td { background: rgba(255,255,255,.02); }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-gold { background: rgba(201,162,39,.15); border-color: rgba(201,162,39,.4); color: #e8d48b; }
        .btn-gold:hover { background: rgba(201,162,39,.25); }
        .btn-gray { background: #1c1c1c; border-color: rgba(255,255,255,.1); color: #b8a98a; }
        .btn-gray:hover { color: #f5f0e0; }
        .btn-red { background: transparent; border-color: rgba(239,68,68,.4); color: #f87171; }
        .btn-red:hover { background: rgba(239,68,68,.1); }
        .btn-sm { padding: 5px 10px; font-size: .74rem; }
        .pill-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: .72rem;
            font-weight: 600;
        }
        .pill-status.active, .pill-status.pending { background: rgba(201,162,39,.15); color: #e8d48b; }
        .pill-status.contacted { background: rgba(59,130,246,.15); color: #93c5fd; }
        .pill-status.resolved { background: rgba(34,197,94,.15); color: #4ade80; }
        .pill-status.inactive { background: rgba(239,68,68,.12); color: #f87171; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .8rem; color: #b8a98a; margin-bottom: 6px; font-weight: 600; }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.12);
            background: #1c1c1c;
            color: #f5f0e0;
            font-size: .9rem;
            font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: rgba(201,162,39,.5); }
        textarea.form-control { min-height: 140px; resize: vertical; }
        .checkbox-line { display: flex; align-items: center; gap: 8px; color: #b8a98a; font-size: .86rem; }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: .86rem;
        }
        .alert-success { background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.3); color: #4ade80; }
        .alert-error, .alert-danger { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.3); color: #f87171; }
        .muted { color: #6b6055; font-size: .78rem; }
        .pagination { display: flex; gap: 6px; margin-top: 18px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: 8px;
            background: #1c1c1c;
            border: 1px solid rgba(255,255,255,.08);
            color: #b8a98a;
            text-decoration: none;
            font-size: .8rem;
        }
        .pagination .active { background: rgba(201,162,39,.18); color: #e8d48b; border-color: rgba(201,162,39,.4); }
        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
        .meta-item { font-size: .82rem; }
        .meta-item .k { color: #6b6055; font-size: .7rem; text-transform: uppercase; letter-spacing: .4px; }
        .meta-item .v { color: #b8a98a; margin-top: 2px; word-break: break-word; }
        .msg-thread { display: flex; flex-direction: column; gap: 10px; }
        .msg {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: .86rem;
            line-height: 1.5;
        }
        .msg.user { align-self: flex-end; background: rgba(201,162,39,.14); border: 1px solid rgba(201,162,39,.3); color: #f5f0e0; }
        .msg.assistant { align-self: flex-start; background: #1c1c1c; border: 1px solid rgba(255,255,255,.08); color: #b8a98a; }
        .msg .meta { font-size: .7rem; color: #6b6055; margin-top: 6px; }
        .toolbar { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; flex-wrap: wrap; }
        .toolbar form { display: flex; gap: 8px; }
        .search-input {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,.12);
            background: #1c1c1c;
            color: #f5f0e0;
            font-size: .84rem;
        }
        select.form-control { width: auto; }
        @media (max-width: 760px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid rgba(255,255,255,.06); }
            .main { padding: 20px 16px; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">Nas Digital<small>Admin Panel</small></div>
            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.knowledge.index') }}" class="{{ request()->routeIs('admin.knowledge.*') ? 'active' : '' }}">Knowledge Base</a>
                <a href="{{ route('admin.human-requests.index') }}" class="{{ request()->routeIs('admin.human-requests.*') ? 'active' : '' }}">
                    Human Requests
                    @if (\App\Models\HumanRequest::where('status', 'pending')->exists())
                        <span class="badge">{{ \App\Models\HumanRequest::where('status', 'pending')->count() }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.conversations.index') }}" class="{{ request()->routeIs('admin.conversations.*') ? 'active' : '' }}">Conversations</a>
                <a href="{{ route('admin.visitors.index') }}" class="{{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}">Visitors</a>
            </nav>
        </aside>
        <main class="main">
            <div class="topbar">
                <h1>@yield('title', 'Dashboard')</h1>
                <div class="user">
                    {{ Auth::user()->name }}
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn-logout" type="submit">Logout</button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>