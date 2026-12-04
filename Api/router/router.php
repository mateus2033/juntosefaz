<?php

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Source\Controllers\UserController;
use Source\Helpers\Response;
use Source\Middleware\Auth as MiddlewareAuth;

return function (App $app): void {

    $app->group('/auth', function (RouteCollectorProxy $group) {
        $group->post('/login', [UserController::class, 'login']);
        $group->post('/register', [UserController::class, 'create']);
    });

    $app->post('/test-middleware', fn ($request, $response) => Response::json($response, 'OK'))
        ->add(MiddlewareAuth::class);
};
