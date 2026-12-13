<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'message',
        'price',
        'status',
    ];

    // Связь: отклик принадлежит заказу
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Связь: отклик принадлежит фрилансеру
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}