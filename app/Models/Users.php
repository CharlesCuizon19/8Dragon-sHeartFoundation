<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Users extends Authenticatable
{
    use Notifiable;

    protected $table = 'users'; // since your ERD table name is USER
    protected $fillable = ['username', 'email', 'password', 'is_active'];
    protected $hidden = ['password'];

    public function roles()
    {
        return $this->belongsToMany(Roles::class, 'user_roles', 'user_id', 'role_id');
    }

    public function user_roles()
    {
        return $this->hasMany(UserRoles::class, 'user_id');
    }
}
