<?php

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Source\Controllers\DocsController;
use Source\Controllers\ProductController;
use Source\Controllers\TransactionController;
use Source\Controllers\UserController;
use Source\Middleware\Auth as MiddlewareAuth;

return function (App $app): void {

    $app->get('/docs', [DocsController::class, 'ui']);
    $app->get('/docs/openapi.json', [DocsController::class, 'specification']);

    $app->group('/auth', function (RouteCollectorProxy $group) {
        $group->post('/login', [UserController::class, 'login']);
        $group->post('/register', [UserController::class, 'create']);
    });

    $app->group('/product', function (RouteCollectorProxy $group) {
        $group->get('', [ProductController::class, 'index']);
        $group->post('/store', [ProductController::class, 'store']);
        $group->delete('/{id}', [ProductController::class, 'delete']);
    })->add(MiddlewareAuth::class);

    $app->group('/transaction', function (RouteCollectorProxy $group) {
        $group->get('', [TransactionController::class, 'index']);
        $group->post('/store', [TransactionController::class, 'store']);
    })->add(MiddlewareAuth::class);
};
