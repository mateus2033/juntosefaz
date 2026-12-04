<?php

namespace Source\Services\Auth;

use Firebase\JWT\JWT;
use Source\Config;
use Source\Model\User;

class GenerateTokenService
{
    public function execute(User $user): string
    {
        $jwt = Config::jwt();
        $now = time();

        return JWT::encode([
            'id' => $user->id,
            'profile' => $user->perfil_id,
            'iat' => $now,
            'exp' => $now + $jwt['ttl'],
        ], $jwt['secret'], 'HS256');
    }
}
