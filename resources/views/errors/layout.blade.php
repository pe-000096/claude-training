<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - 週報システム</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1a1a2e;
            --ink-light: #4a4a5a;
            --ink-muted: #8b8b9a;
            --surface: #faf9f7;
            --surface-raised: #ffffff;
            --border: #e2e0dc;
            --accent: #2d5016;
            --nav-bg: #1a1a2e;
            --nav-active: #ffffff;
            --nav-text: #c8c8d4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Noto Sans JP', sans-serif;
            background: var(--surface);
            color: var(--ink);
            line-height: 1.7;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topnav {
            background: var(--nav-bg);
            height: 48px;
            display: flex;
            align-items: center;
            padding: 0 24px;
        }
        .topnav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--nav-active);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }
        .topnav-brand svg { opacity: 0.85; }
        .error-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }
        .error-card {
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 3px;
            padding: 48px 56px;
            text-align: center;
            max-width: 480px;
            width: 100%;
        }
        .error-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 64px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1;
            margin-bottom: 8px;
        }
        .error-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px;
        }
        .error-message {
            font-size: 13px;
            color: var(--ink-muted);
            margin-bottom: 28px;
            line-height: 1.8;
        }
        .error-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 4px;
            transition: background 0.15s;
        }
        .error-action:hover { background: #3d6b20; }
    </style>
</head>
<body>
    <nav class="topnav">
        <a href="/reports" class="topnav-brand">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><rect x="2" y="1" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><line x1="5.5" y1="5.5" x2="12.5" y2="5.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="8.5" x2="12.5" y2="8.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="11.5" x2="9.5" y2="11.5" stroke="currentColor" stroke-width="1.2"/></svg>
            週報システム
        </a>
    </nav>
    <div class="error-container">
        <div class="error-card">
            @yield('content')
            <a href="/reports" class="error-action">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M8 3L3 7L8 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><line x1="3.5" y1="7" x2="11" y2="7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                トップに戻る
            </a>
        </div>
    </div>
</body>
</html>
