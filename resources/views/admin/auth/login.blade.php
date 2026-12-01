<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход администратора</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; background: radial-gradient(circle at top left, #dceaff, transparent 40%), #f3f6fb; }
        .card { width: min(100%, 440px); padding: 38px; border: 1px solid #e4eaf2; border-radius: 20px; background: #fff; box-shadow: 0 24px 70px #243b5a18; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; font-weight: 750; letter-spacing: -.02em; }
        .mark { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 13px; color: white; background: #315fe8; font-size: 18px; }
        h1 { margin: 0 0 8px; font-size: 25px; letter-spacing: -.03em; }
        .muted { margin: 0 0 26px; color: #63718a; line-height: 1.5; }
        label { display: block; margin: 17px 0 7px; font-size: 14px; font-weight: 650; }
        input[type=email], input[type=password] { width: 100%; height: 46px; padding: 0 13px; border: 1px solid #d4dce8; border-radius: 10px; font: inherit; outline: none; }
        input:focus { border-color: #315fe8; box-shadow: 0 0 0 3px #315fe81c; }
        .remember { display: flex; align-items: center; gap: 9px; margin: 18px 0; color: #536179; font-size: 14px; }
        .remember label { margin: 0; font-weight: 450; }
        button { width: 100%; height: 47px; border: 0; border-radius: 10px; color: #fff; background: #315fe8; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #244ecb; }
        .error { margin-top: 7px; color: #b42318; font-size: 13px; }
        .status { margin-bottom: 16px; padding: 11px 13px; border-radius: 9px; color: #176b42; background: #e9f8ef; font-size: 14px; }
        @media (max-width: 480px) { .card { padding: 28px 22px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand"><span class="mark">K</span><span>KinoTower · Admin</span></div>
        <h1>Вход в панель</h1>
        <p class="muted">Введите учетные данные администратора.</p>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <div class="remember">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                <label for="remember">Запомнить меня</label>
            </div>
            <button type="submit">Войти</button>
        </form>
    </main>
</body>
</html>
