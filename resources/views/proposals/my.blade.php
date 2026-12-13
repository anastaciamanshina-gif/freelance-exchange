<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои отклики</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <!-- Обертка для центрирования -->
    <div style="display: flex; justify-content: center; margin-top: 40px;">
        <div style="width: 100%; max-width: 1200px; padding: 0 20px;">
            
            <h1 style="text-align: left;">Мои отклики</h1>
            <p style="color: #64748b; margin-bottom: 30px;">Здесь вы можете отслеживать статус ваших предложений.</p>

            <div class="orders-grid">
                @forelse($proposals as $proposal)
                    <div class="order-card">
                        <h3>{{ $proposal->order->title }}</h3>
                        <p class="order-category">{{ $proposal->order->category }}</p>
                        
                        <p style="color: #64748b; font-size: 13px; margin-bottom: 10px;">
                            Бюджет заказчика: <strong>{{ number_format($proposal->order->budget, 0, '', ' ') }} ₽</strong>
                        </p>
                        
                        <p style="font-size: 14px; margin-bottom: 10px;"><strong>Ваше сообщение:</strong> {{ $proposal->message }}</p>
                        <p style="font-size: 14px; margin-bottom: 15px;"><strong>Ваша цена:</strong> {{ number_format($proposal->price, 0, '', ' ') }} ₽</p>
                        
                        <div style="margin-top: auto; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                            <p style="margin: 0; font-size: 14px;">
                                <strong>Статус:</strong> 
                                @if($proposal->status == 'pending')
                                    <span style="color: #d97706; font-weight: bold;">Ожидает ответа</span>
                                @elseif($proposal->status == 'accepted')
                                    <span style="color: #16a34a; font-weight: bold;">✅ Принят</span>
                                @elseif($proposal->status == 'rejected')
                                    <span style="color: #dc2626; font-weight: bold;">❌ Отклонен</span>
                                @endif
                            </p>
                            
                            @if($proposal->status == 'accepted')
                                <div style="font-size: 13px; color: #16a34a; margin-top: 10px; background: #dcfce7; padding: 10px; border-radius: 6px;">
                                    <strong>Вы приняты!</strong><br>
                                    Свяжитесь с заказчиком: <br>
                                    <strong>{{ $proposal->order->user->email }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p>Вы еще не отправляли откликов. <a href="{{ route('home') }}">Найти заказы</a></p>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>