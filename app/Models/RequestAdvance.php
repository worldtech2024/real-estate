<?php

namespace App\Models;

use App\Models\Bank;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class RequestAdvance extends Model
{
    protected $fillable = [
        'client_id',
        'bank_employee_id',
        'bank_id',
        'amount',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function bankEmployee()
    {
        return $this->belongsTo(User::class, 'bank_employee_id');
    }


}
