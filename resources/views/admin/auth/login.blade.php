<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Nas Digital</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #050505;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 380px;
            background: #111;
            border: 1px solid rgba(201,162,39,.2);
            border-radius: 16px;
            padding: 36px 30px;
        }
        .login-card h1 {
            color: #e8d48b;
            font-size: 1.3rem;
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: .5px;
        }
        .login-card .sub { text-align: center; color: #6b6055; font-size: .85rem; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: .8rem; color: #b8a98a; margin-bottom: 6px; font-weight: 600; }
        .form-control {
            width: 100%;
            padding: 11px 13px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.12);
            background: #1c1c1c;
            color: #f5f0e0;
            font-size: .9rem;
        }
        .form-control:focus { outline: none; border-color: rgba(201,162,39,.5); }
        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(201,162,39,.45);
            background: rgba(201,162,39,.15);
            color: #e8d48b;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: .5px;
        }
        .btn-login:hover { background: rgba(201,162,39,.25); }
        .alert-error {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.3);
            color: #f87171;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: .85rem;
        }
        .remember { display: flex; align-items: center; gap: 8px; color: #6b6055; font-size: .84rem; margin-bottom: 18px; }
        .back { display: block; text-align: center; margin-top: 18px; color: #6b6055; font-size: .82rem; text-decoration: none; }
        .back:hover { color: #b8a98a; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Nas Digital</h1>
        <p class="sub">Admin Panel Sign In</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" required>
            </div>
            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <a class="back" href="{{ route('home') }}">&larr; Back to website</a>
    </div>
</body>
</html>