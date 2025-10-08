<?php

namespace App\Models;

use App\Models\Deal;
use App\Models\User;
use App\Models\RealEstate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name'];


    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function realEstates()
    {
        return $this->hasMany(RealEstate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
