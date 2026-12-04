<?php

namespace Source\Services\Auth;

use Exception;
use Source\Model\User;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;
use Source\Config;
use Source\Repositories\Base\BaseRepository;

class CreateUserService extends BaseRepository {

    public function __construct(protected GenerateTokenService $gerarTokenService)
    {
        parent::__construct();
    }

    protected function model(): User
    {
        return new User();
    }

    public function execute(array $data): array
    {
        $email = mb_strtolower(trim($data['email']));

        if ($this->exists(['email' => $email])) {
            throw new Exception('Email already registered.', HttpResponse::STATUS_CONFLICT);
        }

        return $this->model
            ->getConnection()
            ->transaction(function () use ($data, $email): array {
                $user = $this->create([
                    'name' => trim($data['name']),
                    'email' => $email,
                    'password' => password_hash($data['password'], PASSWORD_ARGON2ID)
                ]);

            return [
                'user' => $user,
            ];
        });
    }
}