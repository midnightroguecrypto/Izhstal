<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в админку</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <h1>Админ-панель</h1>
            @if($errors->any())
                <div class="login-error">{{ $errors->first('password') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <input type="password" name="password" placeholder="Пароль" required>
                <button type="submit" class="login-btn">Войти</button>
            </form>
        </div>
    </div>
</body>
</html>