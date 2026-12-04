<?php

namespace Tests;

use Illuminate\Database\Capsule\Manager as DB;
use Illuminate\Database\Schema\Blueprint;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

abstract class TestCase extends PHPUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $database = new DB();
        $database->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $database->setAsGlobal();
        $database->bootEloquent();

        DB::schema()->create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->float('price');
            $table->timestamps();
        });

        DB::schema()->create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->double('amount');
            $table->string('method')->nullable();
            $table->string('status')->default('pending');
            $table->string('gateway_id')->nullable()->unique();
            $table->string('idempotency_key');
            $table->timestamps();
            $table->unique(['user_id', 'idempotency_key']);
        });
    }
}
