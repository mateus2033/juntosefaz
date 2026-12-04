<?php

namespace Source\Services\Transaction;

use Source\Model\Transaction;
use Source\Repositories\Base\BaseRepository;

class IndexTransactionService extends BaseRepository {

    protected function model(): Transaction
    {
        return new Transaction();
    }

    public function execute(array $data, int $userId): array
    {
        $page = (int) ($data['page'] ?? 1);
        $perPage = (int) ($data['per_page'] ?? 15);

        $transactions = $this->applyConditions(['user_id' => $userId])
            ->with('product')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $transactions->items(),
            'page' => $transactions->currentPage(),
            'per_page' => $transactions->perPage(),
            'total' => $transactions->total(),
            'last_page' => $transactions->lastPage(),
        ];
    }
}
