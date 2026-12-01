<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Админ-панель') — KinoTower</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f4f7fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; }
        .shell { display: grid; min-height: 100vh; grid-template-columns: 250px 1fr; }
        aside { padding: 26px 18px; color: #eaf0ff; background: #17243c; }
        .brand { display: flex; align-items: center; gap: 11px; margin: 0 8px 42px; font-weight: 750; }
        .mark { display: grid; width: 37px; height: 37px; place-items: center; border-radius: 11px; color: #fff; background: #416cf0; }
        .nav-label { padding: 0 10px; color: #92a1bc; font-size: 11px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        .nav-link { display: block; margin-top: 10px; padding: 12px 11px; border-radius: 9px; color: #f1f4fb; text-decoration: none; background: #ffffff12; }
        .main { min-width: 0; }
        header { display: flex; min-height: 76px; align-items: center; justify-content: space-between; padding: 16px 32px; border-bottom: 1px solid #e5eaf1; background: #fff; }
        header span { color: #61708a; font-size: 14px; }
        header form { margin: 0; }
        .logout { padding: 9px 13px; border: 1px solid #d7deea; border-radius: 9px; color: #33425c; background: #fff; font: inherit; cursor: pointer; }
        .content { padding: 34px; }
        h1 { margin: 0 0 8px; font-size: 28px; letter-spacing: -.03em; }
        .muted { color: #63718a; }
        .panel { max-width: 780px; margin-top: 26px; padding: 24px; border: 1px solid #e5eaf1; border-radius: 15px; background: #fff; box-shadow: 0 8px 26px #23355208; }
        .panel strong { display: block; margin-bottom: 7px; }
        .page-heading { display:flex; align-items:center; justify-content:space-between; gap:18px; margin-bottom:20px; }
        .page-heading h1 { margin-bottom:4px; }
        .button { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:38px; padding:9px 13px; border:0; border-radius:9px; color:#fff; background:#315fe8; font:inherit; font-weight:650; text-decoration:none; cursor:pointer; }
        .button:hover { background:#244ecb; }
        .button.secondary { color:#33425c; border:1px solid #d7deea; background:#fff; }
        .button.danger { background:#c43c49; }
        .button.small { min-height:32px; padding:6px 9px; font-size:13px; }
        .panel.table-wrap { max-width:none; padding:0; overflow-x:auto; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:13px 16px; border-bottom:1px solid #edf0f5; text-align:left; vertical-align:middle; }
        th { color:#64718a; background:#fafbfd; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; }
        td.actions { display:flex; align-items:center; gap:8px; }
        td.actions form { margin:0; }
        .empty { padding:26px 16px; color:#78849a; text-align:center; }
        .pagination { padding:14px 16px; }
        .form-panel { max-width:700px; }
        .form-panel label { display:block; margin:18px 0 7px; font-size:14px; font-weight:650; }
        .form-panel input, .form-panel select, .form-panel textarea { width:100%; min-height:42px; padding:9px 11px; border:1px solid #d4dce8; border-radius:9px; background:#fff; font:inherit; }
        .form-panel textarea { min-height:96px; }
        .form-actions { display:flex; gap:9px; margin-top:23px; }
        .notice { max-width:1000px; margin:14px 0; padding:12px 15px; border-radius:9px; }
        .notice.success { color:#176b42; background:#e9f8ef; }
        .notice.error, .field-error { color:#b42318; }
        .field-error { margin-top:6px; font-size:13px; }
        .filters { display:flex; flex-wrap:wrap; align-items:end; gap:12px; margin-bottom:18px; }
        .filters label { display:grid; gap:5px; color:#536179; font-size:13px; }
        .filters input, .filters select { min-height:38px; padding:8px 10px; border:1px solid #d4dce8; border-radius:8px; background:#fff; font:inherit; }
        .film-title-link { color:#1c3f9a; font-weight:750; text-decoration:none; }
        .film-title-link:hover { text-decoration:underline; }
        .film-open-link { display:block; margin-top:5px; color:#64718a; font-size:12px; text-decoration:none; }
        .detail-panel { max-width:none; }
        .film-overview { display:grid; grid-template-columns:minmax(180px, 280px) minmax(0, 1fr); gap:26px; align-items:start; }
        .film-poster { display:block; width:100%; max-height:420px; object-fit:cover; border-radius:12px; background:#edf0f5; }
        .film-poster-placeholder { display:grid; min-height:260px; place-items:center; padding:20px; border-radius:12px; color:#64718a; background:#edf0f5; text-align:center; }
        .film-facts { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:14px; margin:0; }
        .film-facts div { padding:14px; border:1px solid #edf0f5; border-radius:10px; background:#fafbfd; }
        .film-facts dt { margin-bottom:6px; color:#64718a; font-size:12px; font-weight:700; text-transform:uppercase; }
        .film-facts dd { margin:0; overflow-wrap:anywhere; }
        .detail-section { margin-top:28px; }
        .detail-section h2 { margin:0 0 12px; font-size:19px; }
        .detail-links, .genre-list { display:flex; flex-wrap:wrap; gap:9px; margin-top:18px; }
        .genre-chip { padding:7px 10px; border-radius:999px; color:#33425c; background:#edf2ff; font-size:13px; }
        .status-badge { display:inline-block; padding:5px 8px; border-radius:999px; color:#176b42; background:#e9f8ef; font-size:12px; white-space:nowrap; }
        .status-badge.pending { color:#8a5a00; background:#fff4d6; }
        .status-badge.deleted { color:#8b3038; background:#fdebed; }
        .rating-stars { color:#c27a00; letter-spacing:.08em; white-space:nowrap; }
        @media (max-width: 720px) { .shell { grid-template-columns: 1fr; } aside { padding: 18px; } .brand { margin: 0; } .nav-label, .nav-link { display: none; } header { padding: 14px 20px; } .content { padding: 24px 20px; } .film-overview { grid-template-columns:1fr; } .film-poster { max-width:280px; } .film-facts { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside>
            <div class="brand"><span class="mark">K</span><span>KinoTower Admin</span></div>
            <div class="nav-label">Рабочее пространство</div>
            <a class="nav-link" href="{{ route('admin.dashboard') }}">Обзор</a>
            <a class="nav-link" href="{{ route('admin.countries.index') }}">Страны</a>
            <a class="nav-link" href="{{ route('admin.categories.index') }}">Жанры</a>
            <a class="nav-link" href="{{ route('admin.films.index') }}">Фильмы</a>
            <a class="nav-link" href="{{ route('admin.users.index') }}">Пользователи</a>
            <a class="nav-link" href="{{ route('admin.reviews.index') }}">Отзывы</a>
            <a class="nav-link" href="{{ route('admin.ratings.index') }}">Оценки</a>
        </aside>
        <section class="main">
            <header>
                <strong>@yield('title', 'Обзор')</strong>
                <div style="display:flex;align-items:center;gap:16px">
                    <span>{{ auth('admin')->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="logout" type="submit">Выйти</button>
                    </form>
                </div>
            </header>
            <main class="content">@yield('content')</main>
        </section>
    </div>
</body>
</html>
