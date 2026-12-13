<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'budget',
        'status',
    ];

    // Связь: заказ принадлежит заказчику
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proposals()
{
    return $this->hasMany(Proposal::class);
}
}