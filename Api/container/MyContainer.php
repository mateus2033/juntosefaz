<?php

declare(strict_types=1);

namespace Container;

use DI\Container;
use DI\ContainerBuilder;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Psr7\Factory\ResponseFactory;
use Source\Config;

use function DI\create;

class MyContainer
{
    public static function MyContainer(): Container
    {
        $builder = new ContainerBuilder();
        $builder->useAutowiring(true);
        $builder->addDefinitions([
            'config.database' => Config::database(),
            ResponseFactoryInterface::class => create(ResponseFactory::class),
        ]);
        return $builder->build();
    }
}
