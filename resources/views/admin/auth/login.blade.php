<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>Sign In · Nas Digital Command Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #080807;
            --panel: #0d0d0c;
            --surface: #111110;
            --surface-2: #161614;
            --line: rgba(242, 236, 225, 0.07);
            --line-strong: rgba(242, 236, 225, 0.12);
            --line-gold: rgba(201, 161, 92, 0.28);
            --ink: #f1ece1;
            --ink-2: #b5aea0;
            --ink-3: #7f786b;
            --ink-4: #5d574d;
            --gold: #c9a15c;
            --gold-strong: #e7c47d;
            --gold-soft: rgba(201, 161, 92, 0.14);
            --gold-softer: rgba(201, 161, 92, 0.08);
            --red: #c97a6a;
            --red-soft: rgba(201, 122, 106, 0.12);
            --r: 12px;
            --r-sm: 8px;
        }
        * { box-sizing: border-box; margin: 0; }
        html, body { height: 100%; }
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background:
                radial-gradient(1100px 600px at 80% -10%, rgba(201, 161, 92, 0.07), transparent 60%),
                radial-gradient(900px 500px at -10% 110%, rgba(201, 161, 92, 0.05), transparent 55%),
                var(--bg);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth {
            width: 100%;
            max-width: 400px;
        }
        .auth__brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 34px;
        }
        .auth__mark {
            width: 38px;
            height: 38px;
            color: var(--gold);
        }
        .auth__name {
            font-family: 'Cinzel', 'Georgia', serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: var(--ink);
        }
        .auth__sub {
            font-size: 9.5px;
            letter-spacing: 0.32em;
            text-transform: uppercase;
            color: var(--ink-4);
            margin-top: 3px;
            text-align: center;
        }
        .auth__card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 24px 64px -28px rgba(0, 0, 0, 0.85);
            padding: 34px 32px 30px;
        }
        .auth__card::before {
            content: '';
            display: block;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--line-gold), transparent);
            margin: -34px -32px 30px;
        }
        .auth__title {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: var(--ink);
            margin-bottom: 5px;
        }
        .auth__desc {
            font-size: 12.5px;
            color: var(--ink-3);
            margin-bottom: 26px;
        }
        .auth__error {
            display: flex;
            gap: 9px;
            align-items: flex-start;
            background: var(--red-soft);
            border: 1px solid rgba(201, 122, 106, 0.3);
            color: var(--red);
            border-radius: var(--r-sm);
            padding: 11px 14px;
            font-size: 12.5px;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .auth__error .icon { margin-top: 1px; flex-shrink: 0; }
        .field { margin-bottom: 18px; }
        .field__label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-2);
            margin-bottom: 8px;
            letter-spacing: 0.02em;
        }
        .field__input {
            width: 100%;
            padding: 12px 14px;
            border-radius: var(--r-sm);
            border: 1px solid var(--line-strong);
            background: var(--surface-2);
            color: var(--ink);
            font-size: 14px;
            transition: border-color 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }
        .field__input::placeholder { color: var(--ink-4); }
        .field__input:focus {
            outline: none;
            border-color: var(--gold);
            background: var(--surface);
            box-shadow: 0 0 0 3px var(--gold-softer);
        }
        .field__password {
            position: relative;
        }
        .field__password .field__input {
            padding-right: 44px;
        }
        .field__toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: var(--ink-3);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 160ms ease, background 160ms ease;
        }
        .field__toggle:hover {
            color: var(--gold-strong);
            background: var(--gold-softer);
        }
        .field__toggle:focus-visible,
        .btn:focus-visible,
        .auth__foot a:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }
        .auth__row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .auth__remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--ink-3);
            cursor: pointer;
        }
        .auth__remember input { accent-color: var(--gold); width: 15px; height: 15px; cursor: pointer; }
        .auth__forgot {
            font-size: 12px;
            color: var(--gold);
            text-decoration: none;
        }
        .auth__forgot:hover { color: var(--gold-strong); }
        .btn {
            width: 100%;
            padding: 13px 16px;
            border-radius: var(--r-sm);
            border: 1px solid var(--line-gold);
            background: var(--gold-soft);
            color: var(--gold-strong);
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: background 160ms ease, box-shadow 160ms ease;
        }
        .btn:hover:not(:disabled) {
            background: rgba(201, 161, 92, 0.22);
            box-shadow: 0 0 0 3px var(--gold-softer);
        }
        .btn:active:not(:disabled) { transform: translateY(1px); }
        .btn:disabled { opacity: 0.65; cursor: not-allowed; }
        .auth__foot {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--ink-4);
        }
        .auth__foot a {
            color: var(--ink-2);
            text-decoration: none;
            transition: color 160ms ease;
        }
        .auth__foot a:hover { color: var(--gold-strong); }
    </style>
</head>
<body>
    <div class="auth">
        <div class="auth__brand">
            <svg class="auth__mark" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2 22 12 12 22 2 12z" fill="none" stroke="currentColor" stroke-width="1.5"/>
                <path d="M12 7 17 12 12 17 7 12z" fill="currentColor"/>
            </svg>
            <div>
                <div class="auth__name">NAS DIGITAL</div>
            </div>
        </div>
        <div class="auth__sub">Command Center</div>

        <div class="auth__card">
            <h1 class="auth__title">Sign in</h1>
            <p class="auth__desc">Access the administration interface.</p>

            @if ($errors->any())
                <div class="auth__error" role="alert">
                    <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="field">
                    <label class="field__label" for="email">Email address</label>
                    <input class="field__input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@nasdigital.uk" required autofocus autocomplete="username">
                </div>
                <div class="field">
                    <label class="field__label" for="password">Password</label>
                    <div class="field__password">
                        <input class="field__input" id="password" type="password" name="password" placeholder="••••••••••••" required autocomplete="current-password">
                        <button type="button" class="field__toggle" id="togglePassword" aria-label="Show password" aria-pressed="false">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <div class="auth__row">
                    <label class="auth__remember">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Remember me</span>
                    </label>
                </div>
                <button type="submit" class="btn" id="loginSubmit">Sign In</button>
            </form>

            <p class="auth__foot">
                <a href="{{ route('home') }}">&larr; Back to nasdigital.uk</a>
            </p>
        </div>
    </div>
    <script>
        (function () {
            var pw = document.getElementById('password');
            var toggle = document.getElementById('togglePassword');
            if (pw && toggle) {
                toggle.addEventListener('click', function () {
                    var show = pw.type === 'password';
                    pw.type = show ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(show));
                    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            }
            var form = document.querySelector('.auth__card form');
            var btn = document.getElementById('loginSubmit');
            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.textContent = 'Signing in...';
                });
            }
        })();
    </script>
</body>
</html>