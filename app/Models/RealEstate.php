<?php

namespace App\Models;

use App\Models\Deal;
use App\Models\User;
use App\Models\Gallery;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Database\Eloquent\Model;

class RealEstate extends Model
{
    protected $casts = [
        'features' => 'array',
    ];
    protected $fillable = [
        'user_id',
        'category_id',
        'deal_id',
        'buildOfRealEstate',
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

    protected function buildOfRealEstate()
    {
        return $this->buildOfRealEstate;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($realEstate) {
            $realEstate->buildOfRealEstate = self::generateUniqueNineDigitNumber();
        });
    }

    private static function generateUniqueNineDigitNumber()
    {
        do {
            $buildOfRealEstate = random_int(100000000, 999999999);
        } while (self::buildOfRealEstateExists($buildOfRealEstate));

        return $buildOfRealEstate;
    }

    private static function buildOfRealEstateExists($buildOfRealEstate)
    {
        return self::where('buildOfRealEstate', $buildOfRealEstate)->exists();
    }


    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }



}
