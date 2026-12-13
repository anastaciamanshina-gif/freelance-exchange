<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отклики на заказ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('header')

    <div class="container" style="max-width: 800px; margin-top: 40px;">
        <a href="{{ route('orders.my') }}" style="color: #64748b; text-decoration: none; font-size: 14px; display: inline-block; margin-bottom: 20px;">← Назад к моим заказам</a>
        
        <h1 style="text-align: left;">{{ $order->title }}</h1>
        <p style="color: #64748b; margin-bottom: 30px;">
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
        <h2 style="font-size: 20px; margin-bottom: 15px;">Отклики ({{ $order->proposals->count() }})</h2>

        @forelse($order->proposals as $proposal)
            <div class="card" style="margin-bottom: 15px; border-left: 4px solid #007bff;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h3 style="margin-top: 0; margin-bottom: 5px;">
                            <a href="{{ route('profile.show', $proposal->user->id) }}" style="color: #007bff; text-decoration: none;">{{ $proposal->user->fio }}</a>
                        </h3>
                        <p style="margin: 0; font-size: 14px; color: #64748b;">Предложенная цена: <strong>{{ number_format($proposal->price, 0, '', ' ') }} ₽</strong></p>
                    </div>
                    <span style="background: {{ $proposal->status == 'accepted' ? '#dcfce7' : ($proposal->status == 'rejected' ? '#fee2e2' : '#f1f5f9') }}; color: {{ $proposal->status == 'accepted' ? '#16a34a' : ($proposal->status == 'rejected' ? '#dc2626' : '#475569') }}; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                        {{ $proposal->status }}
                    </span>
                </div>
                
                <p style="margin: 15px 0; color: #333;">{{ $proposal->message }}</p>

                @if($proposal->status == 'pending' && $order->status == 'open')
                    <form action="{{ route('proposals.accept', $proposal->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn" style="background: #16a34a;">Принять отклик</button>
                                        @if($proposal->status == 'accepted')
                    <div style="margin-top: 15px; background: #dcfce7; padding: 10px; border-radius: 6px; font-size: 14px; color: #166534;">
                        <strong>Вы приняли этого фрилансера!</strong><br>
                        Свяжитесь с ним: <strong>{{ $proposal->user->email }}</strong>
                    </div>
                @endif
                    </form>
                @endif
            </div>
        @empty
            <p>Пока нет откликов на этот заказ.</p>
        @endforelse
    </div>
</body>
</html>