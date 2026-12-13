<header>
    <div class="logo">
        <a href="{{ url('/') }}">Freelance</a>
    </div>
    <nav style="display: flex; align-items: center; gap: 20px;">
        <!-- Основная навигация -->
        <a href="{{ url('/') }}">Главная</a>
        <a href="{{ route('orders.index') }}">Заказы</a>
        <a href="{{ route('freelancers.index') }}">Исполнители</a>

        @if(Auth::check())
            <!-- Уведомления для фрилансера -->
            @if(Auth::user()->role === 'freelancer')
                @php
                    $acceptedCount = \App\Models\Proposal::where('user_id', Auth::id())
                                        ->where('status', 'accepted')
                                        ->count();
                @endphp
                @if($acceptedCount > 0 && Route::currentRouteName() !== 'proposals.my')
                    <a href="{{ route('proposals.my') }}" style="position: relative; color: #007bff; text-decoration: none; font-size: 20px;">
                        🔔 <span style="background: #dc2626; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; position: absolute; top: -5px; right: -10px;">{{ $acceptedCount }}</span>
                    </a>
                @endif
            @endif

            <!-- Выпадающее меню пользователя -->
            <div class="user-dropdown" style="position: relative; display: inline-block;">
                <button class="dropdown-btn" style="background: none; border: none; cursor: pointer; font-size: 15px; font-weight: 600; color: #007bff; display: flex; align-items: center; gap: 5px;">
                    {{ Auth::user()->fio }} ▼
                </button>
                <div class="dropdown-content" style="display: none; position: absolute; right: 0; background-color: #fff; min-width: 200px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); border-radius: 8px; z-index: 1; border: 1px solid #eee; margin-top: 10px;">
                    
                    <!-- Ссылки для Заказчика -->
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('orders.my') }}" style="color: #333; padding: 12px 16px; text-decoration: none; display: block; border-bottom: 1px solid #f1f5f9;">Мои заказы</a>
                        <a href="{{ route('orders.create') }}" style="color: #333; padding: 12px 16px; text-decoration: none; display: block; border-bottom: 1px solid #f1f5f9;">Создать заказ</a>
                    @endif

                    <!-- Ссылки для Фрилансера -->
                    @if(Auth::user()->role === 'freelancer')
                        <a href="{{ route('proposals.my') }}" style="color: #333; padding: 12px 16px; text-decoration: none; display: block; border-bottom: 1px solid #f1f5f9;">Мои отклики</a>
                    @endif

                    <!-- Профиль (для всех) -->
                    <a href="{{ route('profile.edit') }}" style="color: #333; padding: 12px 16px; text-decoration: none; display: block;">Настройки профиля</a>
                </div>
            </div>

            <!-- Кнопка "Выйти" (вынесена наружу) -->
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; font-size: 15px; font-weight: 600;">Выйти</button>
            </form>
        @else
            <!-- Ссылки для гостей -->
            @if(Route::currentRouteName() !== 'login')
                <a href="{{ route('login') }}">Войти</a>
            @endif
            @if(Route::currentRouteName() !== 'register')
                <a href="{{ route('register') }}">Регистрация</a>
            @endif
        @endif
    </nav>
</header>

<script>
    document.querySelector('.dropdown-btn').addEventListener('click', function() {
        const content = document.querySelector('.dropdown-content');
        content.style.display = content.style.display === 'block' ? 'none' : 'block';
    });

    window.addEventListener('click', function(e) {
        if (!e.target.matches('.dropdown-btn')) {
            const content = document.querySelector('.dropdown-content');
            if (content && content.style.display === 'block') {
                content.style.display = 'none';
            }
        }
    });
</script>