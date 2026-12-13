<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController; // <-- ДОБАВИЛИ ЭТО
use App\Models\Order;

// Авторизация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Главная
Route::get('/', function (\Illuminate\Http\Request $request) {
    $query = Order::with('user')->where('status', 'open'); // Показываем только открытые заказы

    // Фильтр по категории
    if ($request->has('category') && $request->category != '') {
        $query->where('category', $request->category);
    }

    // Поиск по названию
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $orders = $query->orderBy('created_at', 'desc')->get();
    $categories = ['Дизайн', 'Разработка', 'Тексты', 'Маркетинг']; // Список для фильтра

    return view('welcome', compact('orders', 'categories'));
})->name('home');

// Маршруты, требующие авторизации
Route::middleware('auth')->group(function () {
    // Заказы
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/orders/{id}/complete', [OrderController::class, 'complete'])->name('orders.complete');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // Отклики
    Route::get('/orders/{order}/proposal', [ProposalController::class, 'create'])->name('proposals.create');
    Route::post('/orders/{order}/proposal', [ProposalController::class, 'store'])->name('proposals.store');
    Route::post('/proposals/{id}/accept', [ProposalController::class, 'accept'])->name('proposals.accept');
    Route::get('/my-proposals', [ProposalController::class, 'myProposals'])->name('proposals.my');

    // Профиль (свой)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/portfolio', [ProfileController::class, 'uploadPortfolio'])->name('profile.portfolio.upload');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar.upload');

    // Отзывы
    Route::get('/orders/{order}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

// Публичный профиль (доступен всем)
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/freelancers', [ProfileController::class, 'freelancers'])->name('freelancers.index');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
