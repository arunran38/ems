<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;

class leave extends Model
{
    use Cachable;
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'user_id',
        'leave_type',
        'from_date',
        'to_date',
        'number_of_days',
        'reason',
        'status',
        'applied_on',
    ];
}
