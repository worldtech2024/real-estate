<?php

namespace App\Models;

use App\Models\Deal;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];


    public function deals()
    {
        return $this->hasMany(Deal::class);
    }
}