<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsEntities\Tests;

use PHPUnit\Framework\TestCase;
use Doctrine\Persistence\Mapping\Driver\ClassLocator;
use Doctrine\Persistence\Mapping\Driver\ClassNames;
use Yiisoft\Di\Container;
use Yiisoft\Di\ContainerConfig;

use function dirname;

final class ConfigTest extends TestCase
{
    public function testBase(): void
    {
        $container = $this->createContainer();

        $this->assertInstanceOf(ClassNames::class, $container->get(ClassLocator::class));
    }

    private function createContainer(): Container
    {
        return new Container(
            ContainerConfig::create()->withDefinitions(
                $this->getDiConfig()
            ),
        );
    }

    private function getDiConfig(): array
    {
        return require dirname(__DIR__) . '/config/di.php';
    }
}
