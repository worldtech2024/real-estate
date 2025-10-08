<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Bank;
use App\Models\Deal;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\RealEstate;
use App\Models\Notification;
use App\Models\Subscription;
use App\Models\RequestAdvance;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'image',
        'otp',
        'is_verify',
        'fcm_token',
        'bank_id',
        'date_subscribe',
        'role',
        'city',
        'region',
        'neighborhood',
        'crNumber',
        'valNumber',
        'nafazeNumber',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function realEstates()
    {
        return $this->hasMany(RealEstate::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latest();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }


    public function favorite()
    {
        return $this->hasMany(Favorite::class);
    }

    public function client()
    {
        return $this->hasMany(RequestAdvance::class, 'client_id');
    }

    public function bankEmployee()
    {
        return $this->hasMany(RequestAdvance::class, 'bank_employee_id');
    }


}
