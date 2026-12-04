<?php

namespace Source\Model;

use Illuminate\Database\Eloquent\Model;

class User extends Model {

    protected $table = 'users';

    protected $hidden = [
        'password',
        'updated_at',
        'created_at'
    ];

    protected $fillable = [
        'name', 
        'email',
        'password',
    ];
}