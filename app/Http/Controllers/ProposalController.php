<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Proposal;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    // Показать форму отклика на конкретный заказ
    public function create($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('proposals.create', compact('order'));
    }

    // Сохранить отклик
    public function store(Request $request, $orderId)
    {
        $request->validate([
            'message' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($orderId);

        // Проверка: нельзя откликаться на свой же заказ
        if ($order->user_id === Auth::id()) {
            return back()->withErrors(['error' => 'Вы не можете откликнуться на свой собственный заказ.']);
        }

        Proposal::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'price' => $request->price,
            'status' => 'pending',
        ]);

        return redirect('/')->with('success', 'Отклик успешно отправлен!');
    }

        // Принять отклик
    public function accept($id)
    {
        $proposal = Proposal::findOrFail($id);
        
        // Проверка: только владелец заказа может принять отклик
        if ($proposal->order->user_id !== Auth::id()) {
            return back()->withErrors(['error' => 'Вы не можете принять этот отклик.']);
        }

        // Меняем статус отклика на "принят"
        $proposal->status = 'accepted';
        $proposal->save();

        // Меняем статус заказа на "в работе"
        $proposal->order->status = 'in_progress';
        $proposal->order->save();

        // Опционально: отклоняем все остальные отклики на этот заказ
        Proposal::where('order_id', $proposal->order_id)
                ->where('id', '!=', $proposal->id)
                ->update(['status' => 'rejected']);

        return back()->with('success', 'Отклик принят! Заказ передан в работу.');
    }

        // Показать отклики текущего фрилансера
    public function myProposals()
    {
        $proposals = Proposal::where('user_id', Auth::id())
                    ->with(['order.user'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('proposals.my', compact('proposals'));
    }
}