<?php

namespace Source\Services\Product;

use Source\Model\Product;
use Source\Repositories\Base\BaseRepository;

class IndexProductService extends BaseRepository {

    protected function model(): Product
    {
        return new Product();
    }

    public function execute(array $data): array
    {
        $page = (int) ($data['page'] ?? 1);
        $perPage = (int) ($data['per_page'] ?? 15);

        $products = $this->newQuery()
            ->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $products->items(),
            'page' => $products->currentPage(),
            'per_page' => $products->perPage(),
            'total' => $products->total(),
            'last_page' => $products->lastPage(),
        ];
    }
}
