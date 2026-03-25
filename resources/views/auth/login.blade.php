<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Employee Timesheet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 24px;
        }
        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff; margin-bottom: 12px;
        }
        .login-brand h1 { font-size: 1.5rem; font-weight: 700; color: #f8fafc; }
        .login-brand p  { font-size: .875rem; color: #94a3b8; margin-top: 4px; }

        .login-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 32px;
        }
        .login-card h2 { font-size: 1.1rem; font-weight: 600; color: #f1f5f9; margin-bottom: 24px; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: .85rem; font-weight: 500; color: #cbd5e1; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: .9rem; }
        .form-control {
            width: 100%; padding: 11px 13px 11px 38px;
            background: #0f172a; border: 1px solid #334155;
            border-radius: 8px; font-size: .875rem; font-family: inherit;
            color: #f1f5f9; transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.2); }
        .form-control::placeholder { color: #475569; }
        .form-error { font-size: .78rem; color: #f87171; margin-top: 5px; }

        .remember-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
        .remember-row label { display: flex; align-items: center; gap: 7px; font-size: .85rem; color: #94a3b8; cursor: pointer; }
        .remember-row input[type=checkbox] { accent-color: #6366f1; }

        .btn-login {
            width: 100%; padding: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; border: none; border-radius: 8px; font-size: .95rem;
            font-weight: 600; cursor: pointer; font-family: inherit;
            transition: opacity .15s;
        }
        .btn-login:hover { opacity: .9; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-brand">
            <div class="brand-icon"><i class="fa-solid fa-clock"></i></div>
            <h1>TimesheetPro</h1>
            <p>Employee Attendance & Time Tracking</p>
        </div>

        <div class="login-card">
            <h2>Sign in to your account</h2>

            @if($errors->any())
                <div style="background:#450a0a;border:1px solid #7f1d1d;color:#fca5a5;padding:11px 14px;border-radius:8px;font-size:.85rem;margin-bottom:18px;">
                    <i class="fa-solid fa-circle-xmark"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope"></i>
                        <input id="email" name="email" type="email" class="form-control"
                            placeholder="you@company.com" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password" name="password" type="password" class="form-control"
                            placeholder="••••••••" required>
                    </div>
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In
                </button>
            </form>
        </div>
    </div>
</body>
</html>
