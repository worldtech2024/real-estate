<?php

namespace App\Models;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة مع القسم
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}