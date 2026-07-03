<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Shop Admin' }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #eef2f7; color: #1f2937; }
        a { color: inherit; text-decoration: none; }
        .topbar { background: #0f172a; color: white; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; position: sticky; top: 0; z-index: 20; }
        .brand { display:flex; align-items:center; gap:10px; font-weight:800; }
        .brand-badge { width:36px; height:36px; border-radius:12px; display:grid; place-items:center; background:#2563eb; }
        .topbar-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
        .topbar button { color: white; background: rgba(255,255,255,.10); border: 0; cursor: pointer; font-size: 14px; padding: 8px 12px; border-radius: 999px; }
        .container { max-width: 1180px; margin: 26px auto; padding: 0 18px; }
        .card { background: white; border-radius: 18px; padding: 22px; box-shadow: 0 10px 30px rgba(15, 23, 42, .08); margin-bottom: 18px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .stat { background: white; border-radius: 18px; padding: 22px; box-shadow: 0 10px 25px rgba(15, 23, 42, .08); }
        .stat h3 { margin: 0 0 8px; color: #6b7280; font-size: 14px; }
        .stat strong { font-size: 32px; }
        .app-search { width:100%; border:1px solid #dbe3ef; border-radius: 16px; padding: 14px 16px; font-size: 15px; margin: 12px 0 18px; background:white; }
        .app-grid { display:grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        .app-icon { background:white; border:1px solid #e5e7eb; border-radius: 22px; padding: 18px 12px; text-align:center; box-shadow: 0 10px 25px rgba(15, 23, 42, .07); transition:.15s ease; min-height: 132px; display:flex; flex-direction:column; align-items:center; justify-content:center; }
        .app-icon:hover { transform: translateY(-3px); box-shadow: 0 18px 35px rgba(15, 23, 42, .12); }
        .app-icon .emoji { width:58px; height:58px; border-radius:20px; display:grid; place-items:center; font-size:28px; background:#f1f5f9; margin-bottom:10px; }
        .app-icon strong { font-size: 14px; display:block; }
        .app-icon small { color:#6b7280; margin-top:4px; line-height:1.3; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input, textarea, select { width: 100%; border: 1px solid #d1d5db; border-radius: 12px; padding: 11px 12px; font-size: 14px; background:white; }
        textarea { min-height: 100px; resize: vertical; }
        .btn { display: inline-block; background: #2563eb; color: white; border: 0; border-radius: 12px; padding: 10px 14px; cursor: pointer; font-weight: 700; }
        .btn-secondary { background: #4b5563; }
        .btn-light { background:#e5e7eb; color:#111827; }
        .alert { padding: 12px 14px; border-radius: 12px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        th { color: #6b7280; font-size: 13px; }
        .muted { color: #6b7280; }
        .page-header { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:18px; }
        @media (max-width: 980px) { .app-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } .topbar { align-items: flex-start; flex-direction: column; } .app-grid { grid-template-columns: repeat(2, 1fr); } .page-header { flex-direction:column; align-items:flex-start; } }
    </style>
</head>
<body>
    <nav class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-badge">🛒</span>
            <span>Shop Admin</span>
        </a>
        @auth
            <div class="topbar-actions">
                <span>{{ auth()->user()->name }} ({{ str_replace('_', ' ', auth()->user()->role) }})</span>
                <a class="btn btn-light" href="{{ route('dashboard') }}">Menu</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        @endauth
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <script>
        const appSearch = document.querySelector('[data-app-search]');
        if (appSearch) {
            appSearch.addEventListener('input', function () {
                const keyword = this.value.toLowerCase();
                document.querySelectorAll('[data-app-item]').forEach(function (item) {
                    item.style.display = item.dataset.appItem.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>
