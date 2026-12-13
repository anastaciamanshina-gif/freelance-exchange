<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой профиль</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="margin-top: 40px;">
        <h1 style="text-align: left; margin-bottom: 30px;">Мой профиль</h1>

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">
            
            <!-- ЛЕВАЯ КОЛОНКА (Профиль) -->
            <div style="flex: 1; min-width: 300px;">
                <div class="card" style="padding: 30px; text-align: center;">
                    <!-- Аватар -->
                    <div style="width: 120px; height: 120px; margin: 0 auto 20px auto;">
                        @if(Auth::user()->avatar && file_exists(public_path(Auth::user()->avatar)))
                            <img src="{{ asset(Auth::user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        @else
                            <div style="width: 100%; height: 100%; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold;">
                                {{ mb_substr(Auth::user()->fio, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <!-- Форма загрузки авы -->
                    <form action="{{ route('profile.avatar.upload') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 15px;">
                        @csrf
                        <input type="file" name="avatar" accept="image/*" required style="font-size: 12px; margin-bottom: 10px;">
                        <button type="submit" class="btn" style="font-size: 12px; padding: 6px 12px;">Загрузить фото</button>
                    </form>

                    <h2 style="margin: 0 0 5px 0;">{{ Auth::user()->fio }}</h2>
                    <p style="color: #64748b; margin-bottom: 20px;">{{ Auth::user()->role === 'freelancer' ? 'Фрилансер' : 'Заказчик' }}</p>

                    <!-- Рейтинг (если фрилансер) -->
                    @if(Auth::user()->role === 'freelancer')
                        @php
                            $reviews = Auth::user()->reviewsReceived;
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

                    <!-- Ссылка на публичный профиль -->
<a href="{{ route('profile.show', Auth::id()) }}" class="btn" style="display: block; width: 100%; text-align: center; background: #f1f5f9; color: #333; margin-bottom: 10px; box-sizing: border-box;">Посмотреть как видят другие</a>                </div>
            </div>

            <!-- ПРАВАЯ КОЛОНКА (Редактирование и Портфолио) -->
            <div style="flex: 2; min-width: 300px;">
                
                <!-- Форма редактирования -->
                <div class="card" style="padding: 25px; margin-bottom: 20px;">
                    <h3 style="margin-top: 0;">Редактировать данные</h3>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <label>О себе:</label>
                        <textarea name="bio" rows="3" placeholder="Расскажите о своем опыте...">{{ $user->bio }}</textarea>

                        <label>Навыки (через запятую):</label>
                        <input type="text" name="skills" value="{{ $user->skills }}" placeholder="PHP, Laravel, Дизайн, Копирайтинг">

                        <button type="submit" class="btn" style="width: 100%;">Сохранить изменения</button>
                    </form>
                </div>

                <!-- Форма загрузки работы -->
                <div class="card" style="padding: 25px; margin-bottom: 20px;">
                    <h3 style="margin-top: 0;">Добавить работу в портфолио</h3>
                    <form action="{{ route('profile.portfolio.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Название (опционально):</label>
                        <input type="text" name="title" placeholder="Например: Логотип для кофейни">
                        
                        <label>Картинка (jpg, png, до 2 МБ):</label>
                        <input type="file" name="image" accept="image/*" required>

                        <button type="submit" class="btn">Загрузить</button>
                    </form>
                </div>

                <!-- Портфолио -->
                <div class="card" style="padding: 25px;">
                    <h3 style="margin-top: 0;">Мое портфолио</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px;">
                        @forelse($portfolios as $item)
                            <div style="width: 150px;">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" style="width: 100%; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                <p style="font-size: 12px; text-align: center; margin-top: 5px;">{{ $item->title ?? 'Без названия' }}</p>
                            </div>
                        @empty
                            <p style="color: #94a3b8;">Портфолио пока пустое.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>