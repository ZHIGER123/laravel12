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
        @media (max-width: 720px) { .shell { grid-template-columns: 1fr; } aside { padding: 18px; } .brand { margin: 0; } .nav-label, .nav-link { display: none; } header { padding: 14px 20px; } .content { padding: 24px 20px; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside>
            <div class="brand"><span class="mark">K</span><span>KinoTower Admin</span></div>
            <div class="nav-label">Рабочее пространство</div>
            <a class="nav-link" href="{{ route('admin.dashboard') }}">Обзор</a>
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
