<?php

namespace Source\Model;

use Illuminate\Database\Eloquent\Model;

class GatewayToken extends Model {

    protected $table = 'gateway_tokens';

    protected $fillable = [
        'gateway', 
        'price',
        'access_token',
        'expires_at'
    ];
}