<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'salon_id',
        'branch_name',
        'branch_code',
        'phone',
        'address',
        'city',
        'timezone',
        'is_main',
        'status',
    ];

    public function salon()
    {
        return $this->belongsTo(Salon::class);
    }
}
