<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Форма отзыва для конкретного заказа
    public function create($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Проверка: только владелец заказа может оставить отзыв
        if ($order->user_id !== Auth::id()) {
            return back()->withErrors(['error' => 'Вы не можете оставить отзыв на этот заказ.']);
        }

        // Проверка: заказ должен быть завершен
        if ($order->status !== 'closed') {
            return back()->withErrors(['error' => 'Отзыв можно оставить только после завершения заказа.']);
        }

        // Находим принятый отклик (чтобы узнать, кому оставлять отзыв)
        $proposal = $order->proposals()->where('status', 'accepted')->first();

        if (!$proposal) {
            return back()->withErrors(['error' => 'На этот заказ не был принят ни один фрилансер.']);
        }

        // Проверка: нельзя оставить два отзыва на один заказ
        $existingReview = Review::where('order_id', $order->id)->first();
        if ($existingReview) {
            return back()->withErrors(['error' => 'Вы уже оставили отзыв на этот заказ.']);
        }

        return view('reviews.create', compact('order', 'proposal'));
    }

    // Сохранить отзыв
    public function store(Request $request, $orderId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($orderId);
        $proposal = $order->proposals()->where('status', 'accepted')->first();

        if (!$proposal) {
            return back()->withErrors(['error' => 'Ошибка: не найден фрилансер.']);
        }

        Review::create([
            'order_id' => $order->id,
            'reviewer_id' => Auth::id(),
            'reviewee_id' => $proposal->user_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('orders.my')->with('success', 'Отзыв успешно оставлен!');
    }
}