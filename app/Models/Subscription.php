<?php
namespace App\Models;

use App\Models\DefaultSubscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{

    protected $fillable = [
        'default_subscription_id',
        'user_id',
        'date_subscribe',
        'paid',
    ];

    public function defaultSubscription()
    {
        return $this->belongsTo(DefaultSubscription::class);
    }

    protected $appends = ['end_date', 'is_active'];

    public function getEndDateAttribute()
    {
        return Carbon::parse($this->date_subscribe)->addDays(30)->toDateString();
    }

    public function getIsActiveAttribute()
    {
        return $this->paid === 'paid' && Carbon::parse($this->date_subscribe)->addDays(30)->isFuture();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
