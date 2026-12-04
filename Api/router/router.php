<?php

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Source\Controllers\UserController;

return function (App $app): void {

    $app->group('/auth', function (RouteCollectorProxy $group) {
        $group->post('/login', [UserController::class, 'login']);
        $group->post('/register', [UserController::class, 'create']);
    });
};
