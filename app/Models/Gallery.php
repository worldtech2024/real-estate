<?php

namespace App\Models;

use App\Models\RealEstate;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'image',
        'real_estate_id',
    ];

    public function realEstate()
    {
        return $this->belongsTo(RealEstate::class);
    }
}