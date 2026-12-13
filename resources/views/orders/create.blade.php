<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать заказ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div style="max-width: 600px; margin: 40px auto; padding: 0 20px;">
        <!-- Убрали text-align: left, чтобы заголовок встал по центру -->
        <h1>Создать новый заказ</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" class="card" style="padding: 25px;">
            @csrf
            
            <label>Название заказа:</label>
            <input type="text" name="title" placeholder="Например: Нужен логотип для кофейни" required>

            <label>Описание:</label>
            <textarea name="description" rows="4" placeholder="Подробно опишите задачу..." required></textarea>

            <label>Категория:</label>
            <select name="category" required>
                <option value="Дизайн">Дизайн</option>
                <option value="Разработка">Разработка</option>
                <option value="Тексты">Тексты</option>
                <option value="Маркетинг">Маркетинг</option>
            </select>

            <label>Бюджет (руб.):</label>
            <input type="number" name="budget" placeholder="5000" required>

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Опубликовать заказ</button>
        </form>
    </div>
</body>
</html>