<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    
    protected $fillable = [
        'username', 'password', 'role'
    ];
    
    protected $hidden = [
        'password'
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPharmacist()
    {
        return $this->role === 'pharmacist';
    }
}