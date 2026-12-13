<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль: {{ $user->fio }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="margin-top: 40px;">
        <div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">
            
            <!-- Левая колонка (Аватар и данные) -->
            <div style="flex: 1; min-width: 300px;">
                <div class="card" style="padding: 30px; text-align: center;">
                    <!-- Аватар -->
                    <div style="width: 120px; height: 120px; margin: 0 auto 20px auto;">
                        @if($user->avatar && file_exists(public_path($user->avatar)))
                            <img src="{{ asset($user->avatar) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        @else
                            <div style="width: 100%; height: 100%; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold;">
                                {{ mb_substr($user->fio, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <h2 style="margin: 0 0 5px 0;">{{ $user->fio }}</h2>
                    <p style="color: #64748b; margin-bottom: 20px;">{{ $user->role === 'freelancer' ? 'Фрилансер' : 'Заказчик' }}</p>

                    <!-- Рейтинг -->
                    @if($user->role === 'freelancer')
                        @php
                            $reviews = $user->reviewsReceived;
                            $avgRating = $reviews->avg('rating');
                        @endphp
                        <div style="margin-bottom: 20px;">
                            @if($reviews->count() > 0)
                                <span style="color: #fbbf24; font-size: 20px;">★</span> 
                                <strong>{{ number_format($avgRating, 1) }}</strong> 
                                <span style="color: #94a3b8; font-size: 13px;">({{ $reviews->count() }} отзывов)</span>
                            @else
                                <span style="color: #94a3b8; font-size: 13px;">Нет отзывов</span>
                            @endif
                        </div>
                    @endif

                    <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 20px 0;">
                    
                    <p style="text-align: left;"><strong>На сайте с:</strong> {{ $user->created_at->format('d.m.Y') }}</p>
                </div>
            </div>

            <!-- Правая колонка (О себе, Навыки, Портфолио) -->
            <div style="flex: 2; min-width: 300px;">
                
                <!-- О себе -->
                <div class="card" style="padding: 25px; margin-bottom: 20px;">
                    <h3 style="margin-top: 0;">О себе</h3>
                    <p>{{ $user->bio ?? 'Пользователь пока не заполнил это поле.' }}</p>
                </div>

                <!-- Навыки -->
                <div class="card" style="padding: 25px; margin-bottom: 20px;">
                    <h3 style="margin-top: 0;">Навыки</h3>
                    <div>
                        @if($user->skills)
                            @foreach(explode(',', $user->skills) as $skill)
                                <span style="background: #e0f2fe; color: #0369a1; padding: 5px 12px; border-radius: 15px; margin-right: 8px; margin-bottom: 8px; font-size: 14px; display: inline-block;">{{ trim($skill) }}</span>
                            @endforeach
                        @else
                            <p style="color: #94a3b8;">Навыки не указаны.</p>
                        @endif
                    </div>
                </div>

                <!-- Портфолио -->
                <div class="card" style="padding: 25px;">
                    <h3 style="margin-top: 0;">Портфолио</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px;">
                        @forelse($user->portfolios as $item)
                            <div style="width: 150px;">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" style="width: 100%; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                <p style="font-size: 12px; text-align: center; margin-top: 5px;">{{ $item->title ?? 'Без названия' }}</p>
                            </div>
                        @empty
                            <p style="color: #94a3b8;">Пользователь пока не добавил работы.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px; margin-bottom: 40px;">
            <a href="javascript:history.back()" class="btn" style="background: #64748b;">Назад</a>
        </div>
    </div>
</body>
</html>