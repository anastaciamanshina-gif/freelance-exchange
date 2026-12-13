<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="margin-top: 40px;">
        <h1 style="text-align: left;">Мои заказы</h1>

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="orders-grid">
            @forelse($orders as $order)
                <div class="order-card">
                    <h3>{{ $order->title }}</h3>
                    <p class="order-category">{{ $order->category }}</p>
                                        <p style="color: #64748b; font-size: 13px; margin-bottom: 10px;">
                        Бюджет: {{ number_format($order->budget, 0, '', ' ') }} ₽ | Статус: 
                        @if($order->status == 'open')
                            <span style="color: #007bff; font-weight: bold;">Открыт</span>
                        @elseif($order->status == 'in_progress')
                            <span style="color: #d97706; font-weight: bold;">В работе</span>
                        @elseif($order->status == 'closed')
                            <span style="color: #16a34a; font-weight: bold;">Завершен</span>
                        @else
                            {{ $order->status }}
                        @endif
                    </p>
                    
                    <p class="order-desc">{{ $order->description }}</p>

                    <!-- Кнопка завершения -->
                    @if($order->status == 'in_progress')
                        <form action="{{ route('orders.complete', $order->id) }}" method="POST" style="margin-bottom: 10px;">
                            @csrf
                            <button type="submit" class="btn" style="background: #64748b; width: 100%; font-size: 14px;">Завершить заказ</button>
                        </form>
                    @endif

                    <!-- Кнопка отзыва -->
                    @if($order->status == 'closed')
                        @php
                            $hasReview = \App\Models\Review::where('order_id', $order->id)->exists();
                        @endphp
                        @if(!$hasReview)
                            <a href="{{ route('reviews.create', $order->id) }}" class="btn" style="background: #d97706; width: 100%; text-align: center; font-size: 14px; margin-bottom: 10px;">Оставить отзыв</a>
                        @else
                            <p style="color: #16a34a; font-size: 13px; margin-bottom: 10px;">✅ Отзыв оставлен</p>
                        @endif
                    @endif

                    <div style="margin-top: 15px; border-top: 1px solid #f1f5f9; padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; color: #64748b;">Отклики ({{ $order->proposals->count() }})</span>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn" style="font-size: 13px; padding: 6px 12px;">Смотреть</a>
                    </div>
                </div>
            @empty
                <p>У вас пока нет заказов. <a href="{{ route('orders.create') }}">Создать первый</a></p>
            @endforelse
        </div>
    </div>
</body>
</html>