<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 450px; margin-top: 60px;">
        <h1>Регистрация</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="card" style="padding: 25px;">
            @csrf
            <label>ФИО:</label>
            <input type="text" name="fio" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Пароль:</label>
            <input type="password" name="password" required>

            <label>Подтвердите пароль:</label>
            <input type="password" name="password_confirmation" required>

            <label>Кто вы?</label>
            <select name="role">
                <option value="customer">Заказчик (ищу исполнителя)</option>
                <option value="freelancer">Фрилансер (ищу работу)</option>
            </select>

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Зарегистрироваться</button>
        </form>
        
        <p style="text-align: center; margin-top: 15px; color: #64748b; font-size: 14px;">
            Уже есть аккаунт? <a href="{{ route('login') }}" style="color: #007bff;">Войти</a>
        </p>
    </div>
</body>
</html>