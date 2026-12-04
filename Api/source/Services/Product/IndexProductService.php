<?php

namespace Source\Services\Product;

use Illuminate\Database\Eloquent\Builder;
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
        $search = trim($data['search'] ?? '');

        $products = $this->newQuery()
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $group) use ($search): void {
                $group->where('name', 'like', '%' . addcslashes($search, '\\%_') . '%');

                $price = str_replace(',', '.', $search);

                if (is_numeric($price)) {
                    $group->orWhereRaw('ROUND(price, 2) = ROUND(?, 2)', [round((float) $price, 2)]);
                }
            }))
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
