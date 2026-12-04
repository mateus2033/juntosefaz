<?php

namespace Source\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}