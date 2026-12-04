<?php

use Container\MyContainer;
use DI\Bridge\Slim\Bridge;
use Source\Config;
use Source\Helpers\Error;

ini_set('display_errors', '0');

$raiz = dirname(__DIR__);

require $raiz . '/vendor/autoload.php';
Config::loadEnv();
require $raiz . '/eloquent/bootstrap.php';

$app = Bridge::create(MyContainer::MyContainer());
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
//$app->add(RemoverBarraFinalMiddleware::class);
$app->addErrorMiddleware(false, true, false)->setDefaultErrorHandler(Error::class);

(require $raiz . '/router/router.php')($app);

$app->run();
