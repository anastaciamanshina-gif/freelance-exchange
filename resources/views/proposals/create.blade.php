<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отклик на заказ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 600px; margin-top: 40px;">
        <h1>Отклик на заказ: {{ $order->title }}</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('proposals.store', $order->id) }}" method="POST" class="card" style="padding: 20px;">
            @csrf
            
            <p><strong>Бюджет заказчика:</strong> {{ number_format($order->budget, 0, '', ' ') }} ₽</p>

            <label>Ваше сообщение:</label>
            <textarea name="message" rows="4" placeholder="Расскажите, почему вы подходите для этой задачи..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px;"></textarea>

            <label>Предлагаемая цена (руб.):</label>
            <input type="number" name="price" placeholder="5000" required>

            <button type="submit" class="btn" style="width: 100%; margin-top: 15px;">Отправить отклик</button>
        </form>
    </div>
</body>
</html>