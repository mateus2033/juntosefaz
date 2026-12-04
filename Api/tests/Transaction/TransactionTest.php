<?php

namespace Tests\Transaction;

use Exception;
use Source\FormRequest\Transaction\StoreTransactionFormRequest;
use Source\Model\Product;
use Source\Model\Transaction;
use Source\Services\Gateway\GatewayClientService;
use Source\Services\Transaction\IndexTransactionService;
use Source\Services\Transaction\LogTransactionService;
use Source\Services\Transaction\StoreTransactionService;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::create(['name' => 'Mouse sem Fio', 'price' => 89.90]);
    }

    public function testCreatesTransaction(): void
    {
        $gateway = $this->createMock(GatewayClientService::class);
        $gateway->expects($this->once())->method('execute')->willReturn(['id' => 'pay_1', 'status' => 'approved']);

        $transaction = $this->service($gateway)->execute($this->payload(), 1);

        $this->assertSame(179.8, $transaction->amount);
        $this->assertSame('approved', $transaction->status);
        $this->assertSame('pay_1', $transaction->gateway_id);
    }

    public function testDoesNotDuplicateTransactionWithSameKey(): void
    {
        $gateway = $this->createMock(GatewayClientService::class);
        $gateway->expects($this->once())->method('execute')->willReturn(['id' => 'pay_1', 'status' => 'approved']);

        $first = $this->service($gateway)->execute($this->payload(), 1);
        $second = $this->service($gateway)->execute($this->payload(), 1);

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, Transaction::count());
    }

    public function testRejectsSameKeyWithDifferentQuantity(): void
    {
        $gateway = $this->createStub(GatewayClientService::class);
        $gateway->method('execute')->willReturn(['id' => 'pay_1', 'status' => 'approved']);

        $this->service($gateway)->execute($this->payload(), 1);

        $this->expectException(Exception::class);
        $this->expectExceptionCode(409);

        $this->service($gateway)->execute($this->payload(['quantity' => 5]), 1);
    }

    public function testFailsWhenProductDoesNotExist(): void
    {
        $gateway = $this->createMock(GatewayClientService::class);
        $gateway->expects($this->never())->method('execute');

        $this->expectException(Exception::class);
        $this->expectExceptionCode(404);

        $this->service($gateway)->execute($this->payload(['product_id' => 999]), 1);
    }

    public function testKeepsTransactionPendingWhenGatewayFails(): void
    {
        $gateway = $this->createStub(GatewayClientService::class);
        $gateway->method('execute')->willThrowException(new Exception('Payment gateway unavailable.', 502));

        try {
            $this->service($gateway)->execute($this->payload(), 1);
            $this->fail('Expected the gateway exception.');
        } catch (Exception $e) {
            $this->assertSame(502, $e->getCode());
        }

        $this->assertSame('pending', Transaction::first()->status);
    }

    public function testListsOnlyTransactionsOfTheUser(): void
    {
        $gateway = $this->createStub(GatewayClientService::class);
        $gateway->method('execute')->willReturnOnConsecutiveCalls(
            ['id' => 'pay_1', 'status' => 'approved'],
            ['id' => 'pay_2', 'status' => 'approved']
        );

        $this->service($gateway)->execute($this->payload(), 1);
        $this->service($gateway)->execute($this->payload(), 2);

        $result = (new IndexTransactionService())->execute([], 1);

        $this->assertSame(1, $result['total']);
        $this->assertSame(1, $result['data'][0]->user_id);
    }

    public function testRejectsInvalidPaymentMethod(): void
    {
        $formRequest = new StoreTransactionFormRequest();

        $this->assertFalse($formRequest->validate($this->payload(['method' => 'boleto'])));
        $this->assertArrayHasKey('method', $formRequest->errors());
    }

    private function service(GatewayClientService $gateway): StoreTransactionService
    {
        return new StoreTransactionService($gateway, $this->createStub(LogTransactionService::class));
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'product_id' => $this->product->id,
            'quantity' => 2,
            'method' => 'pix',
            'idempotency_key' => 'pedido-0001',
        ], $overrides);
    }
}
