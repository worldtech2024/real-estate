<?php

namespace App\Models;

use App\Models\User;
use App\Models\Category;
use App\Models\RealEstate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deal extends Model
{
    use HasFactory;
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

   public function realEstates()
    {
        return $this->hasMany(RealEstate::class);
    }

}
