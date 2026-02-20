<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';

    public function leaves()
    {
        return $this->hasMany(leave::class);
    }

    public function salaries()
    {
        return $this->hasMany(salary::class);
    }

    public function attendance()
    {
        return $this->hasMany(attendance::class);
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'designation',
        'phone_number',
        'date_of_joining',
    ];
}
