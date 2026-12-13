<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оставить отзыв</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 600px; margin-top: 40px;">
        <h1>Оставить отзыв на заказ</h1>
        <p><strong>Заказ:</strong> {{ $order->title }}</p>
        <p><strong>Фрилансер:</strong> {{ $proposal->user->fio }}</p>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reviews.store', $order->id) }}" method="POST" class="card" style="padding: 20px;">
            @csrf

            <label>Оценка (1–5):</label>
            <select name="rating" required>
                <option value="5">5 — Отлично</option>
                <option value="4">4 — Хорошо</option>
                <option value="3">3 — Нормально</option>
                <option value="2">2 — Плохо</option>
                <option value="1">1 — Ужасно</option>
            </select>

            <label>Текст отзыва:</label>
            <textarea name="comment" rows="4" placeholder="Напишите отзыв о работе фрилансера..." style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px;"></textarea>

            <button type="submit" class="btn" style="width: 100%;">Отправить отзыв</button>
        </form>
    </div>
</body>
</html>