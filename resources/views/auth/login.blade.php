<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 400px; margin-top: 60px;">
        <h1>Вход</h1>
        
        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="card" style="padding: 25px;">
            @csrf
            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Пароль:</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Войти</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px; color: #64748b; font-size: 14px;">
            Нет аккаунта? <a href="{{ route('register') }}" style="color: #007bff;">Зарегистрироваться</a>
        </p>
    </div>
</body>
</html>