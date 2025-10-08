<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bank extends Model
{
   use HasFactory;

   protected $fillable = [
      'name',
      'image',
      'status',
      'city',
   ];

   public function users()
   {
      return $this->hasMany(User::class);
   }
}
