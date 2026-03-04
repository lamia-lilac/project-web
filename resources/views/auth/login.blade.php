<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — TaskFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f0fdf4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(circle at 20% 50%, rgba(5,150,105,.12) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(37,99,235,.08) 0%, transparent 40%);
        }
        .login-box {
            background: #ffffff;
            border: 1px solid #a7f3d0;
            border-radius: 16px;
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(5,150,105,.15);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .login-logo h1 {
            font-size: 1.8rem; font-weight: 700;
            background: linear-gradient(135deg, #059669, #2563eb);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .login-logo p { color: #64748b; font-size: .85rem; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: .8rem; font-weight: 500; color: #64748b; margin-bottom: 6px; }
        input {
            width: 100%; background: #ecfdf5; border: 1px solid #a7f3d0;
            border-radius: 8px; color: #1e293b; padding: 10px 14px;
            font-size: .875rem; font-family: inherit; transition: border-color .2s;
        }
        input:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,.1); }
        .btn {
            width: 100%; padding: 11px; border-radius: 8px;
            background: #059669; color: #fff; border: none;
            font-size: .9rem; font-weight: 600; cursor: pointer;
            margin-top: 8px; transition: background .2s;
        }
        .btn:hover { background: #047857; }
        .alert-error {
            background: rgba(220,38,38,.1); border: 1px solid rgba(220,38,38,.3);
            color: #b91c1c; padding: 10px 14px; border-radius: 8px;
            font-size: .82rem; margin-bottom: 16px;
        }
        .demo-credentials {
            margin-top: 24px; padding: 16px;
            background: rgba(5,150,105,.06); border: 1px solid rgba(5,150,105,.2);
            border-radius: 10px;
        }
        .demo-credentials p { font-size: .75rem; color: #059669; font-weight: 600; margin-bottom: 8px; }
        .demo-credentials table { width: 100%; }
        .demo-credentials td { font-size: .75rem; color: #64748b; padding: 2px 0; }
        .demo-credentials td:first-child { font-weight: 500; color: #1e293b; width: 70px; }
        .checkbox-row {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 16px;
        }
        .checkbox-row input { width: auto; }
        .checkbox-row label { margin: 0; font-size: .82rem; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-logo">
        <h1>⚡ TaskFlow</h1>
        <p>Project & Task Management System</p>
    </div>

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="••••••••" required>
        </div>
        <div class="checkbox-row">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn">Sign In →</button>
    </form>

    <div class="demo-credentials">
        <p>🔑 Demo Credentials</p>
        <table>
            <tr><td>Admin</td><td>admin@gmail.com / 123456</td></tr>
            <tr><td>Manager</td><td>manager@gmail.com / 123456</td></tr>
            <tr><td>User 1</td><td>user1@gmail.com / 123456</td></tr>
        </table>
    </div>
</div>
</body>
</html>
