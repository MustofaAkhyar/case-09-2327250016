<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: #1f2937;
        }

        .error-box {
            width: 100%;
            max-width: 480px;
            padding: 2.5rem 2rem;
            text-align: center;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }

        .error-code {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }

        h1 { font-size: 1.4rem; margin: 1rem 0 0.5rem; }

        p { margin: 0 0 1.75rem; color: #6b7280; line-height: 1.6; }

        .actions { display: flex; flex-wrap: wrap; gap: 0.6rem; justify-content: center; }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.25rem;
            border-radius: 0.65rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .btn-primary { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: #fff; }
        .btn-outline { background: #fff; color: #1e3a8a; border-color: #cbd5e1; }
    </style>
</head>
<body>
    <div class="error-box">
        <div class="error-code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>

        <div class="actions">
            <a href="javascript:history.back()" class="btn btn-outline">Kembali</a>
            <a href="{{ url('/') }}" class="btn btn-primary">Ke Beranda</a>
        </div>
    </div>
</body>
</html>
