<?php

namespace Source\Services\Auth;

use Exception;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\Config;
use Source\Model\User;
use Source\Repositories\Base\BaseRepository;

class LoginService extends BaseRepository {

    public function __construct(protected GenerateTokenService $generateTokenService)
    {
        parent::__construct();
    }

    protected function model(): User
    {
        return new User();
    }

    public function execute(string $email, string $password): array
    {

        $user = $this->findWhereFirst(['email' => $email]);

        $isPasswordValid = password_verify($password, $user?->password);
        
        if (!$user || !$isPasswordValid) {
            throw new Exception('Invalid email or password.', HttpResponse::STATUS_UNAUTHORIZED);
        }
 
        $token = $this->generateTokenService->execute($user);

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => Config::jwt()['ttl']
        ];
    }
}