<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefaultSubscription extends Model
{
    protected $fillable = [
        'amount',
        'type'
    ];
}