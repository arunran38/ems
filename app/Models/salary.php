<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class salary extends Model
{
    protected $table = 'salaries';

    public function user()
    {
        return $this->belongsTo(User::class);
    }       

    protected $fillable = [
        'user_id',
        'salary_month',
        'Year',
        'basic_pay',
        'allowances',
        'deductions',
        'net_salary',
    ];
}
