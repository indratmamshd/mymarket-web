<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyMarket - @yield('title')</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(to bottom, #000000 0%, #8a4a00 50%, #ff9500 100%);
        }

        .auth-card {
            width: 100%;
            max-width: 380px;
            padding: 32px 28px;
            border-radius: 20px;
            color: #fff;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }

        .auth-card h1 {
            text-align: center;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0 0 24px;
        }

        .auth-field { margin-bottom: 18px; }

        .auth-card label {
            display: block;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 6px;
        }

        .auth-card input,
        .auth-card select {
            width: 100%;
            padding: 10px 14px;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            background: rgba(255, 255, 255, 0.25);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .auth-card input::placeholder { color: rgba(255, 255, 255, 0.7); }
        .auth-card input:focus,
        .auth-card select:focus { background: rgba(255, 255, 255, 0.35); }
        .auth-card select option { color: #000; }

        .auth-card .btn-submit {
            width: 100%;
            margin-top: 6px;
            padding: 11px;
            border: none;
            border-radius: 10px;
            background: #fff;
            color: #b35a00;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-card .btn-submit:hover { background: #ffe9cc; }

        .auth-card .footer-link {
            text-align: center;
            margin: 18px 0 0;
            font-size: 0.9rem;
        }

        .auth-card a {
            color: #fff;
            font-weight: 600;
        }

        .error-text {
            color: #ffd6d6;
            font-size: 0.85rem;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        @yield('content')
    </div>
</body>
</html>