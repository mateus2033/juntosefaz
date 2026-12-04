<?php

namespace Source\Services\Product;

use Exception;
use Source\Model\Product;
use Source\Repositories\Base\BaseRepository;
use Fig\Http\Message\StatusCodeInterface as HttpResponse;

class DeleteProductService extends BaseRepository {

    protected function model(): Product
    {
        return new Product();
    }

    public function execute(int $id) 
    {
        if (!$this->deleteById($id)) {
            throw new Exception('Product not found.', HttpResponse::STATUS_NOT_FOUND);
        }
    
        return true;
    }
}