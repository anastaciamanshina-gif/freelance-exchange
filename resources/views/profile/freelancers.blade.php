<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Исполнители</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="margin-top: 40px;">
        <h1 style="text-align: left;">Наши исполнители</h1>
        <p style="color: #64748b; margin-bottom: 30px;">Найдите специалиста по навыкам и рейтингу.</p>

        <!-- Фильтр -->
        <div class="card" style="padding: 15px; margin-bottom: 30px;">
            <form action="{{ route('freelancers.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
                <label style="margin: 0; font-weight: 600;">Фильтр по навыку:</label>
                <select name="skill" onchange="this.form.submit()" style="width: auto; margin: 0;">
                    <option value="">Все специалисты</option>
                    @foreach($skills as $skill)
                        <option value="{{ $skill }}" {{ request('skill') == $skill ? 'selected' : '' }}>{{ $skill }}</option>
                    @endforeach
                </select>
                @if(request('skill'))
                    <a href="{{ route('freelancers.index') }}" style="color: #dc2626; text-decoration: none; font-size: 14px;">Сбросить</a>
                @endif
            </form>
        </div>

        <!-- Сетка исполнителей -->
        <div class="orders-grid">
            @forelse($freelancers as $freelancer)
                <div class="order-card" style="text-align: left;">
                    <h3 style="margin-bottom: 5px;">{{ $freelancer->fio }}</h3>
                    
                    @php
                        $reviews = $freelancer->reviewsReceived;
                        $avgRating = $reviews->avg('rating');
                    @endphp
                    
                    <p style="margin-bottom: 10px;">
                        @if($reviews->count() > 0)
                            <span style="color: #fbbf24; font-size: 18px;">★</span> 
                            <strong>{{ number_format($avgRating, 1) }}</strong> 
                            <span style="color: #94a3b8; font-size: 13px;">({{ $reviews->count() }} отзывов)</span>
                        @else
                            <span style="color: #94a3b8; font-size: 13px;">Нет отзывов</span>
                        @endif
                    </p>

                    <div style="margin-bottom: 15px; flex: 1;">
                        @if($freelancer->skills)
                            @foreach(explode(',', $freelancer->skills) as $skill)
                                <span style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 12px; margin-right: 5px; font-size: 12px; display: inline-block; margin-bottom: 5px;">{{ trim($skill) }}</span>
                            @endforeach
                        @else
                            <span style="color: #94a3b8; font-size: 13px;">Навыки не указаны</span>
                        @endif
                    </div>

<a href="{{ route('profile.show', $freelancer->id) }}" class="btn" style="display: block !important; width: 100%; text-align: center; margin-top: 15px; box-sizing: border-box;">Посмотреть профиль</a>                </div>
            @empty
                <p>Пока нет зарегистрированных фрилансеров.</p>
            @endforelse
        </div>
    </div>
</body>
</html>