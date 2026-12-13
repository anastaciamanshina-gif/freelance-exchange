<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Показать форму создания
    public function create()
    {
        return view('orders.create');
    }

    // Сохранить заказ
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'budget' => 'required|numeric|min:0',
        ]);

        Order::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'budget' => $request->budget,
            'status' => 'open',
        ]);

        return redirect('/')->with('success', 'Заказ успешно создан!');
    }

        // Показать мои заказы и отклики на них
    public function myOrders()
    {
        // Берем заказы текущего пользователя вместе с откликами и их авторами
        $orders = Order::where('user_id', Auth::id())
                    ->with(['proposals.user'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('orders.my', compact('orders'));
    }

        // Завершить заказ
    public function complete($id)
    {
        $order = Order::findOrFail($id);

        // Проверка: только владелец может завершить заказ
        if ($order->user_id !== Auth::id()) {
            return back()->withErrors(['error' => 'Вы не можете завершить этот заказ.']);
        }

        $order->status = 'closed';
        $order->save();

        return back()->with('success', 'Заказ успешно завершен!');
    }

        // Список всех заказов (для страницы "Заказы")
    public function index(Request $request)
    {
        $query = Order::with('user')->where('status', 'open');

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $categories = ['Дизайн', 'Разработка', 'Тексты', 'Маркетинг'];

        return view('orders.index', compact('orders', 'categories'));
    }

        public function show($id)
    {
        $order = Order::with(['proposals.user', 'user'])->findOrFail($id);
        
        // Проверка: только владелец заказа может видеть отклики
        if ($order->user_id !== Auth::id()) {
            return redirect('/')->withErrors(['error' => 'У вас нет доступа к этому заказу.']);
        }

        return view('orders.show', compact('order'));
    }
}