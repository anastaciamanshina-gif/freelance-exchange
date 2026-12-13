<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Portfolio;

class ProfileController extends Controller
{
    // Показать свой профиль (для редактирования)
    public function edit()
    {
        $user = Auth::user();
        $portfolios = Portfolio::where('user_id', $user->id)->get();
        $reviews = $user->reviewsReceived()->with('reviewer', 'order')->orderBy('created_at', 'desc')->get(); // <-- ДОБАВИЛИ
        return view('profile.edit', compact('user', 'portfolios', 'reviews'));
    }

    // Обновить свой профиль
    public function update(Request $request)
    {
        $request->validate([
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->bio = $request->bio;
        $user->skills = $request->skills;
        $user->save();

        return back()->with('success', 'Профиль обновлен!');
    }

    // Показать публичный профиль фрилансера (для заказчика)
    public function show($id)
    {
        $user = User::findOrFail($id);
        // $user->portfolios подгрузится автоматически через связь
        return view('profile.show', compact('user'));
    }

    // Загрузка работы в портфолио
    public function uploadPortfolio(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'title' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('portfolio'), $filename);

            Portfolio::create([
                'user_id' => Auth::id(),
                'image' => 'portfolio/' . $filename,
                'title' => $request->title,
            ]);
        }

        return back()->with('success', 'Работа добавлена в портфолио!');
    }

        // Список всех фрилансеров
     public function freelancers(Request $request)
    {
        $query = User::where('role', 'freelancer')->with('reviewsReceived');

        // Фильтр по навыку (категории)
        if ($request->has('skill') && $request->skill != '') {
            $query->where('skills', 'like', '%' . $request->skill . '%');
        }

        $freelancers = $query->orderBy('created_at', 'desc')->get();
        
        // Список доступных навыков для фильтра (можно вынести в базу, но пока так)
        $skills = ['Дизайн', 'Разработка', 'Тексты', 'Маркетинг'];

        return view('profile.freelancers', compact('freelancers', 'skills'));
    }

        public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('avatar')) {
            // Удаляем старую аватарку
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }

            $file = $request->file('avatar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('avatars'), $filename);
            
            $user->avatar = 'avatars/' . $filename;
            $user->save();
        }

        return back()->with('success', 'Аватар обновлен!');
    }
}