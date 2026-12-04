<?php

namespace Source\Services\Product;

use Source\Model\Product;
use Source\Repositories\Base\BaseRepository;

class StoreProductService extends BaseRepository {

    protected function model(): Product
    {
        return new Product();
    }

    public function execute(array $data)
    {   

        return $this->model
            ->getConnection()
            ->transaction(function () use ($data): array {
                $product = $this->create([
                    'name' => $data['name'],
                    'price' => $data['price']
                ]);

            return [
                'product' => $product,
            ];
        });
    }
}