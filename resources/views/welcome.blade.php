<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Org Events — School Organization Events Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background: #f7fbff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: #ffffff; border-top: 6px solid #2657dc; border-radius: 1rem; max-width: 520px; width: 100%; padding: 48px 40px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,.3); }
        .badge { display: inline-block; background: #e2eefe; color: #265ddc; font-size: 12px; font-weight: bold; padding: 6px 14px; border-radius: 999px; letter-spacing: 1px; margin-bottom: 18px; }
        h1 { color: #1e3a8a; font-size: 2.2rem; margin-bottom: 8px; }
        .subtitle { color: #64748b; font-size: 1rem; margin-bottom: 32px; }
        .buttons { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 13px 30px; border-radius: .5rem; font-weight: 600; text-decoration: none; font-size: .95rem; transition: transform .15s ease, box-shadow .15s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,.2); }
        .btn-primary { background: #1e3a8a; color: #fff; }
        .btn-outline { background: #fff; color: #1e3a8a; border: 2px solid #1e3a8a; }
        .footer { margin-top: 28px; color: #94a3b8; font-size: .8rem; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">IT 110 · FINAL PROJECT</span>
        <h1>Org Events</h1>
        <p class="subtitle">School Organization Events Management System</p>

        <div class="buttons">
            <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
        </div>

        <p class="footer">Group AIGO1 · Laravel 13</p>
    </div>
</body>
</html>