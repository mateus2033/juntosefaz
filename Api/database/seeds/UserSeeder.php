<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class UserSeeder extends AbstractSeed
{
    public function run(): void
    {
        $this->table('users')
            ->insert([
                'name' => 'Usuário de Teste',
                'email' => 'teste@juntosefaz.test',
                'password' => password_hash('senha-de-teste-123', PASSWORD_ARGON2ID),
            ])
            ->saveData();
    }
}
