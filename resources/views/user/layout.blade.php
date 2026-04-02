<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>週報システム</title>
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
            --border-light: #eeede9;
            --accent: #2d5016;
            --accent-bg: #e8f0e0;
            --nav-bg: #2e4057;
            --nav-text: #c8d4dc;
            --nav-active: #ffffff;
            --status-draft-bg: #f5f0e6;
            --status-draft-text: #7a6830;
            --status-draft-dot: #c4a84a;
            --status-submitted-bg: #e6eef5;
            --status-submitted-text: #30537a;
            --status-submitted-dot: #4a8ac4;
            --status-approved-bg: #e6f5eb;
            --status-approved-text: #2d6b3f;
            --status-approved-dot: #3da35d;
            --danger: #a63d40;
            --focus-ring: rgba(45, 80, 22, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Noto Sans JP', sans-serif;
            background: var(--surface);
            color: var(--ink);
            line-height: 1.7;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        .topnav {
            background: var(--nav-bg);
            height: 48px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topnav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--nav-active);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.02em;
        }
        .topnav-brand svg { opacity: 0.85; }
        .topnav-spacer { flex: 1; }
        .topnav-user {
            color: var(--nav-text);
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
        }
        .topnav-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #4a6070;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 11px;
            font-weight: 500;
        }
        .topnav-links {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-left: 32px;
        }
        .topnav-links a {
            color: var(--nav-text);
            text-decoration: none;
            font-size: 12px;
            padding: 4px 0;
            border-bottom: 2px solid transparent;
            transition: all 0.15s;
        }
        .topnav-links a:hover { color: var(--nav-active); }
        .topnav-links a.active {
            color: var(--nav-active);
            border-bottom-color: var(--nav-active);
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        .user-dropdown-btn {
            background: none;
            border: none;
            color: var(--nav-text);
            font-size: 12px;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.15s;
        }
        .user-dropdown-btn:hover { background: rgba(255,255,255,0.1); }
        .user-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 36px;
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 4px;
            min-width: 160px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 200;
        }
        .user-dropdown:hover .user-dropdown-menu { display: block; }
        .user-dropdown-menu a {
            display: block;
            padding: 8px 14px;
            font-size: 13px;
            color: var(--ink);
            text-decoration: none;
            transition: background 0.1s;
        }
        .user-dropdown-menu a:hover { background: var(--surface); }
        .user-dropdown-menu a.active-user { font-weight: 700; color: var(--accent); }
        .user-dropdown-menu .divider {
            border-top: 1px solid var(--border-light);
            margin: 4px 0;
        }

        .subnav {
            background: var(--surface-raised);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            display: flex;
            align-items: center;
            height: 44px;
            gap: 24px;
        }
        .subnav-title {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
        }
        .subnav-spacer { flex: 1; }
        .subnav-action {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 14px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            border-radius: 4px;
            transition: background 0.15s;
        }
        .subnav-action:hover { background: #3d6b20; }

        .main {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px 24px 64px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: var(--accent-bg);
            border-left: 3px solid var(--accent);
            font-size: 13px;
            color: var(--accent);
            margin-bottom: 20px;
        }

        .panel {
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 3px;
        }
        .panel-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .panel-header h2 {
            font-size: 14px;
            font-weight: 700;
            color: var(--ink);
        }
        .panel-body { padding: 20px; }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            padding: 9px 16px;
            font-size: 11px;
            font-weight: 500;
            color: var(--ink-muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-align: left;
            border-bottom: 1px solid var(--border);
            background: #f7f6f3;
        }
        .data-table tbody td {
            padding: 11px 16px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-light);
            vertical-align: middle;
        }
        .data-table tbody tr { transition: background 0.1s; }
        .data-table tbody tr:hover { background: #f7f6f3; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        .cell-author { font-weight: 500; color: var(--ink); }
        .cell-date {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: var(--ink-light);
        }
        .cell-actions { display: flex; gap: 4px; }
        .cell-actions a {
            padding: 3px 8px;
            font-size: 11px;
            color: var(--ink-light);
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 3px;
            transition: all 0.12s;
        }
        .cell-actions a:hover {
            color: var(--ink);
            border-color: var(--border);
            background: var(--surface);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 10px 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
        }
        .status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }
        .status-draft { background: var(--status-draft-bg); color: var(--status-draft-text); }
        .status-draft::before { background: var(--status-draft-dot); }
        .status-submitted { background: var(--status-submitted-bg); color: var(--status-submitted-text); }
        .status-submitted::before { background: var(--status-submitted-dot); }
        .status-approved { background: var(--status-approved-bg); color: var(--status-approved-text); }
        .status-approved::before { background: var(--status-approved-dot); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-primary:hover { background: #3d6b20; }
        .btn-ghost { background: transparent; color: var(--ink-light); border-color: var(--border); }
        .btn-ghost:hover { background: var(--surface); color: var(--ink); }

        .form-row { margin-bottom: 20px; }
        .form-row label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-light);
            margin-bottom: 5px;
            letter-spacing: 0.02em;
        }
        .form-row input,
        .form-row textarea,
        .form-row select {
            width: 100%;
            padding: 8px 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink);
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 4px;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .form-row input:focus,
        .form-row textarea:focus,
        .form-row select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--focus-ring);
        }
        .form-row textarea {
            height: 220px;
            font-family: 'JetBrains Mono', 'Noto Sans JP', monospace;
            font-size: 13px;
            line-height: 1.8;
            resize: vertical;
        }
        .form-actions {
            display: flex;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid var(--border-light);
            margin-top: 24px;
        }

        .detail-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            color: var(--ink-muted);
            margin-top: 4px;
        }
        .detail-meta span { display: flex; align-items: center; gap: 4px; }
        .detail-content {
            white-space: pre-wrap;
            font-size: 14px;
            line-height: 1.9;
            color: var(--ink);
            padding: 20px 0;
        }
        .detail-footer {
            font-size: 11px;
            color: var(--ink-muted);
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
            font-family: 'JetBrains Mono', monospace;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--ink-muted);
            margin-bottom: 16px;
        }
        .breadcrumb a { color: var(--ink-muted); text-decoration: none; }
        .breadcrumb a:hover { color: var(--ink); }

        .detail-actions {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }
        .btn-workflow { padding: 8px 24px; font-size: 13px; font-weight: 700; }
        .btn-submit {
            background: var(--status-submitted-bg);
            color: var(--status-submitted-text);
            border-color: var(--status-submitted-dot);
        }
        .btn-submit:hover { background: #d4dff0; }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--ink-muted);
            font-size: 13px;
        }

        /* ---- Like & Comment ---- */
        .like-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
        }
        .like-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: none;
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 13px;
            font-family: inherit;
            color: var(--ink-light);
            cursor: pointer;
            transition: all 0.15s;
        }
        .like-btn:hover { background: #fdf5f5; border-color: #e8c4c4; color: var(--danger); }
        .like-btn.liked { background: #fdf5f5; border-color: #e8c4c4; color: var(--danger); }
        .like-names { font-size: 12px; color: var(--ink-muted); }

        .comments-section { margin-top: 24px; }
        .comments-section h3 {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 12px;
        }
        .comment-item {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-light);
        }
        .comment-item:last-child { border-bottom: none; }
        .comment-meta {
            font-size: 12px;
            color: var(--ink-muted);
            margin-bottom: 4px;
        }
        .comment-meta strong { color: var(--ink); font-weight: 500; }
        .comment-body { font-size: 14px; line-height: 1.7; }
        .comment-form { margin-top: 16px; }
        .comment-form textarea {
            width: 100%;
            height: 80px;
            padding: 8px 12px;
            font-size: 13px;
            font-family: inherit;
            color: var(--ink);
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 4px;
            resize: vertical;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .comment-form textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--focus-ring);
        }
        .comment-form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 8px;
        }

        .likes-count {
            font-size: 12px;
            color: var(--danger);
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
    </style>
</head>
<body>
    @php $currentUser = session('current_user', '田中太郎'); @endphp
    <nav class="topnav">
        <a href="/my" class="topnav-brand">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><rect x="2" y="1" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><line x1="5.5" y1="5.5" x2="12.5" y2="5.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="8.5" x2="12.5" y2="8.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="11.5" x2="9.5" y2="11.5" stroke="currentColor" stroke-width="1.2"/></svg>
            週報システム
        </a>
        <div class="topnav-links">
            <a href="/my" class="{{ request()->is('my*') ? 'active' : '' }}">マイ週報</a>
            <a href="/feed" class="{{ request()->is('feed*') ? 'active' : '' }}">みんなの週報</a>
        </div>
        <div class="topnav-spacer"></div>
        <div class="user-dropdown">
            <button class="user-dropdown-btn">
                <div class="topnav-avatar">{{ mb_substr($currentUser, 0, 1) }}</div>
                {{ $currentUser }}
                <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M2 4L5 7L8 4" stroke="currentColor" stroke-width="1.2"/></svg>
            </button>
            <div class="user-dropdown-menu">
                @foreach(['田中太郎', '鈴木花子', '佐藤次郎', '山田美咲', '伊藤健一'] as $name)
                    <a href="/switch-user?name={{ urlencode($name) }}&redirect={{ urlencode(request()->path()) }}" class="{{ $currentUser === $name ? 'active-user' : '' }}">{{ $name }}</a>
                @endforeach
                <div class="divider"></div>
                <a href="/reports">管理者画面へ</a>
            </div>
        </div>
    </nav>

    <div class="subnav">
        <span class="subnav-title">@yield('subnav-title', 'マイ週報')</span>
        <div class="subnav-spacer"></div>
        @yield('subnav-action')
    </div>

    <div class="main">
        @if(session('success'))
            <div class="alert">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.2"/><path d="M4.5 7L6.5 9L9.5 5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
</body>
</html>
