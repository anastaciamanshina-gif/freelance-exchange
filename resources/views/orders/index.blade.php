<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все заказы</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="margin-top: 40px;">
        <h1 style="text-align: left;">Все заказы</h1>

        <!-- Поиск и фильтр -->
        <div class="card" style="padding: 15px; margin-bottom: 30px;">
            <form action="{{ route('orders.index') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <input type="text" name="search" placeholder="Поиск по названию..." value="{{ request('search') }}" style="flex: 1; min-width: 200px; margin: 0;">
                
                <select name="category" style="width: auto; margin: 0;">
                    <option value="">Все категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn" style="margin: 0;">Найти</button>
                
                @if(request('search') || request('category'))
                    <a href="{{ route('orders.index') }}" style="color: #dc2626; text-decoration: none; font-size: 14px; margin-left: 10px;">Сбросить</a>
                @endif
            </form>
        </div>

        <!-- Сетка заказов -->
        <div class="orders-grid">
            @forelse($orders as $order)
                <div class="order-card" style="display: flex; flex-direction: column;">
                    <h3>{{ $order->title }}</h3>
                    <p class="order-category">{{ $order->category }}</p>
                    <p class="order-desc" style="flex-grow: 1;">{{ Str::limit($order->description, 100) }}</p>
                    <div class="order-footer">
                        <span class="order-budget">{{ number_format($order->budget, 0, '', ' ') }} ₽</span>
                        <span class="order-user">{{ $order->user->fio }}</span>
                    </div>
                    @if(Auth::check() && Auth::user()->role === 'freelancer')
                        <a href="{{ route('proposals.create', $order->id) }}" class="btn" style="display: block; width: 100%; box-sizing: border-box; margin-top: 15px; text-align: center;">Откликнуться</a>
                    @endif
                </div>
            @empty
                <p>По вашему запросу ничего не найдено.</p>
            @endforelse
        </div>
    </div>
</body>
</html>