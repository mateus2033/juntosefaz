<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class ProductSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Teclado Mecânico', 'price' => 249.90],
            ['name' => 'Mouse sem Fio', 'price' => 89.90],
            ['name' => 'Monitor 24 Polegadas', 'price' => 899.00],
            ['name' => 'Headset USB', 'price' => 159.50],
            ['name' => 'Webcam Full HD', 'price' => 199.99],
        ];

        $this->table('products')
            ->insert($products)
            ->saveData();
    }
}
