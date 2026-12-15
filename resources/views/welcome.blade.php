<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>FreelanceHub - Биржа фриланса</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <!-- ШИРОКИЙ БАННЕР (на всю ширину) -->
    <div class="hero-wide">
        <div class="hero-content">
            <h1>Найди лучшего исполнителя для своей задачи</h1>
            <p>Тысячи фрилансеров готовы помочь с дизайном, кодом, текстами и не только.</p>
            
            <!-- Поиск внутри баннера -->
            <form action="{{ route('home') }}" method="GET" class="hero-search">
                <input type="text" name="search" placeholder="Поиск по названию..." value="{{ request('search') }}">
                <select name="category">
                    <option value="">Все категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn">Найти</button>
                @if(request('search') || request('category'))
                    <a href="{{ route('home') }}" class="reset-link">Сбросить</a>
                @endif
            </form>
        </div>
    </div>

    
    <!-- СЕТКА ЗАКАЗОВ -->
    <div class="container" style="margin-top: 40px;">
        
        <!-- Категории (горизонтально) -->
        <div class="categories-row">
            <a href="{{ route('home', ['category' => 'Дизайн']) }}" class="category-pill">🎨 Дизайн</a>
            <a href="{{ route('home', ['category' => 'Разработка']) }}" class="category-pill">💻 Разработка</a>
            <a href="{{ route('home', ['category' => 'Тексты']) }}" class="category-pill">✍️ Тексты</a>
            <a href="{{ route('home', ['category' => 'Маркетинг']) }}" class="category-pill">📱 Маркетинг</a>
        </div>

        <h2>Последние заказы</h2>
        
                <div class="orders-grid">
            @forelse($orders as $order)
                <div class="order-card" style="display: flex; flex-direction: column;">
                    <h3>{{ $order->title }}</h3>
                    <p class="order-category">{{ $order->category }}</p>
                    <p class="order-desc" style="flex-grow: 1;">{{ Str::limit($order->description, 80) }}</p>
                    <div class="order-footer">
                        <span class="order-budget">{{ number_format($order->budget, 0, '', ' ') }} ₽</span>
                        <span class="order-user">{{ $order->user->fio }}</span>
                    </div>
                    @if(Auth::check() && Auth::user()->role === 'freelancer')
                        <a href="{{ route('proposals.create', $order->id) }}" class="btn" style="display: block; width: 100%; box-sizing: border-box; margin-top: 15px; text-align: center;">Откликнуться</a>
                    @endif
                </div>
            @empty
                <p>Пока нет заказов. Станьте первым!</p>
            @endforelse
        </div>
    </div>
</body>
</html>