<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class FilterSave extends Model
{
    protected $fillable = [
        'user_id',
        'city',
        'category_id',
        'type',
        'price_min',
        'price_max',
        'area_min',
        'area_max'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}