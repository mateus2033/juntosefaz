<?php

namespace Tests\Product;

use Exception;
use Source\FormRequest\Product\StoreProductFormRequest;
use Source\Model\Product;
use Source\Services\Product\DeleteProductService;
use Source\Services\Product\IndexProductService;
use Source\Services\Product\StoreProductService;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function testStoresProduct(): void
    {
        $result = (new StoreProductService())->execute(['name' => 'Mouse sem Fio', 'price' => 89.90]);

        $this->assertSame('Mouse sem Fio', $result['product']->name);
        $this->assertSame(1, Product::count());
    }

    public function testListsProductsWithPagination(): void
    {
        Product::create(['name' => 'Mouse sem Fio', 'price' => 89.90]);
        Product::create(['name' => 'Headset USB', 'price' => 159.50]);

        $result = (new IndexProductService())->execute(['per_page' => 1, 'page' => 2]);

        $this->assertSame(2, $result['total']);
        $this->assertSame(2, $result['last_page']);
        $this->assertSame('Headset USB', $result['data'][0]->name);
    }

    public function testSearchesProductsByNameAndPrice(): void
    {
        Product::create(['name' => 'Mouse sem Fio', 'price' => 89.90]);
        Product::create(['name' => 'Headset USB', 'price' => 159.50]);

        $byName = (new IndexProductService())->execute(['search' => 'mouse']);
        $byPrice = (new IndexProductService())->execute(['search' => '159,50']);

        $this->assertSame(1, $byName['total']);
        $this->assertSame('Mouse sem Fio', $byName['data'][0]->name);
        $this->assertSame(1, $byPrice['total']);
        $this->assertSame('Headset USB', $byPrice['data'][0]->name);
    }

    public function testDeletesProduct(): void
    {
        $product = Product::create(['name' => 'Mouse sem Fio', 'price' => 89.90]);

        (new DeleteProductService())->execute($product->id);

        $this->assertSame(0, Product::count());
    }

    public function testFailsToDeleteMissingProduct(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionCode(404);

        (new DeleteProductService())->execute(999);
    }

    public function testRejectsInvalidProductData(): void
    {
        $formRequest = new StoreProductFormRequest();

        $this->assertFalse($formRequest->validate(['name' => '', 'price' => 'abc']));
        $this->assertArrayHasKey('name', $formRequest->errors());
        $this->assertArrayHasKey('price', $formRequest->errors());
    }
}
