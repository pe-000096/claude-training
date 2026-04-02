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
            --nav-bg: #1a1a2e;
            --nav-text: #c8c8d4;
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

        /* ---- Top Navigation ---- */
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
        }
        .topnav-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #3a3a5e;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 11px;
            font-weight: 500;
        }

        /* ---- Sub Navigation ---- */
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

        /* ---- Main Content ---- */
        .main {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px 24px 64px;
        }

        /* ---- Alert ---- */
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

        /* ---- Card / Panel ---- */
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

        /* ---- Table ---- */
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

        .cell-author {
            font-weight: 500;
            color: var(--ink);
        }
        .cell-date {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: var(--ink-light);
        }
        .cell-actions {
            display: flex;
            gap: 4px;
        }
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
        .cell-actions .act-danger:hover {
            color: var(--danger);
            border-color: #e8c4c4;
            background: #fdf5f5;
        }

        /* ---- Status Badge ---- */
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

        /* ---- Buttons ---- */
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
        .btn-primary {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }
        .btn-primary:hover { background: #3d6b20; }
        .btn-ghost {
            background: transparent;
            color: var(--ink-light);
            border-color: var(--border);
        }
        .btn-ghost:hover {
            background: var(--surface);
            color: var(--ink);
        }

        /* ---- Forms ---- */
        .form-row {
            margin-bottom: 20px;
        }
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
        .form-row select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238b8b9a' d='M2 4l4 4 4-4'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }
        .form-actions {
            display: flex;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid var(--border-light);
            margin-top: 24px;
        }

        /* ---- Detail Page ---- */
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
        .breadcrumb a {
            color: var(--ink-muted);
            text-decoration: none;
        }
        .breadcrumb a:hover { color: var(--ink); }

        /* ---- Stats Grid ---- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--surface-raised);
            border: 1px solid var(--border);
            border-radius: 3px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .stat-count {
            font-size: 28px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            line-height: 1;
            color: var(--ink);
        }
        .stat-label {
            font-size: 11px;
            color: var(--ink-muted);
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .stat-card-draft .stat-count { color: var(--status-draft-text); }
        .stat-card-submitted .stat-count { color: var(--status-submitted-text); }
        .stat-card-approved .stat-count { color: var(--status-approved-text); }

        /* ---- Workflow Buttons ---- */
        .detail-actions {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }
        .btn-workflow {
            padding: 8px 24px;
            font-size: 13px;
            font-weight: 700;
        }
        .btn-submit {
            background: var(--status-submitted-bg);
            color: var(--status-submitted-text);
            border-color: var(--status-submitted-dot);
        }
        .btn-submit:hover { background: #d4dff0; }
        .btn-approve {
            background: var(--status-approved-bg);
            color: var(--status-approved-text);
            border-color: var(--status-approved-dot);
        }
        .btn-approve:hover { background: #d4f0db; }

        /* ---- Subnav Badge ---- */
        .subnav-badge {
            background: var(--status-submitted-bg);
            color: var(--status-submitted-text);
            font-size: 11px;
            font-weight: 700;
            padding: 1px 8px;
            border-radius: 10px;
            font-family: 'JetBrains Mono', monospace;
        }

        .likes-count {
            font-size: 12px;
            color: var(--danger);
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* ---- Empty State ---- */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--ink-muted);
            font-size: 13px;
        }
    </style>
</head>
<body>
    <nav class="topnav">
        <a href="/reports" class="topnav-brand">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><rect x="2" y="1" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><line x1="5.5" y1="5.5" x2="12.5" y2="5.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="8.5" x2="12.5" y2="8.5" stroke="currentColor" stroke-width="1.2"/><line x1="5.5" y1="11.5" x2="9.5" y2="11.5" stroke="currentColor" stroke-width="1.2"/></svg>
            週報システム
        </a>
        <div class="topnav-spacer"></div>
        <div class="topnav-user">
            <a href="/my" style="color: var(--nav-text); text-decoration: none; font-size: 11px; padding: 3px 10px; border: 1px solid rgba(255,255,255,0.2); border-radius: 3px; margin-right: 12px; transition: all 0.15s;" onmouseover="this.style.borderColor='rgba(255,255,255,0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'">ユーザー画面へ</a>
            <div class="topnav-avatar">管</div>
            管理者
        </div>
    </nav>

    @php $pendingCount = \App\Models\WeeklyReport::where('status', 'submitted')->count(); @endphp
    <div class="subnav">
        <a href="/reports" class="subnav-title" style="text-decoration:none; color:var(--ink); {{ request()->is('reports/activities') ? '' : 'font-weight:700;' }}">週報一覧</a>
        <a href="/reports/activities" class="subnav-title" style="text-decoration:none; color:var(--ink-light); {{ request()->is('reports/activities') ? 'font-weight:700; color:var(--ink);' : '' }}">アクティビティ</a>
        @if($pendingCount > 0)
            <span class="subnav-badge">承認待ち {{ $pendingCount }}</span>
        @endif
        <div class="subnav-spacer"></div>
        <a href="/reports/create" class="subnav-action">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><line x1="7" y1="2" x2="7" y2="12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><line x1="2" y1="7" x2="12" y2="7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            新規作成
        </a>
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
