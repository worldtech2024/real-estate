<?php

namespace App\Models;

use App\Models\User;
use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class RealEstate extends Model
{
    protected $casts = [
        'features' => 'array',
    ];
    protected $fillable = [
        'user_id',
        'category_id',
        'buildNumber',
        'title',
        'description',
        'type',
        'latitude',
        'longitude',
        'city',
        'region',
        'neighborhood',
        'street',
        'buildingNumber',
        'price',
        'commission',
        'totalPrice',
        'area',
        'status',
        'views',
        'siteRequest',
        'numberOfInquiries',
        'features',
        'rentPrice',
        'rentDuration',
        'electronicPdf',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    protected function buildNumber()
    {
        return $this->buildNumber;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($realEstate) {
            $realEstate->buildNumber = self::generateUniqueNineDigitNumber();
        });
    }

    private static function generateUniqueNineDigitNumber()
    {
        do {
            $buildNumber = random_int(100000000, 999999999);
        } while (self::buildNumberExists($buildNumber));

        return $buildNumber;
    }

    private static function buildNumberExists($buildNumber)
    {
        return self::where('buildNumber', $buildNumber)->exists();
    }

}