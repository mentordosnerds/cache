<?php

declare(strict_types=1);

/**
 * This file is part of mentordosnerds/cache.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/mentordosnerds/cache
 * @copyright Copyright (c) 2024 Felipe Sayão Lobato Abreu <github@mentordosnerds.com>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

use MentorDosNerds\Cache\CacheConfigProvider;
use MentorDosNerds\Cache\Config\CacheConfig;
use MentorDosNerds\Cache\ServiceProvider\CacheServiceProvider;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Container\ContainerInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

final class CacheServiceProviderTest extends TestCase
{
    public function testFactoriesResolveConfigAndCachePool(): void
    {
        $factories = (new CacheServiceProvider())->getFactories();
        foreach ($factories as $factory) {
            self::assertIsCallable($factory);
        }

        $container = new class($factories) implements ContainerInterface {
            private array $factories;
            private array $services = [];

            public function __construct(array $factories)
            {
                $this->factories = $factories;
            }

            public function has(string $id): bool
            {
                return isset($this->factories[$id]);
            }

            public function get(string $id)
            {
                return $this->services[$id] ?? ($this->services[$id] = ($this->factories[$id])($this));
            }
        };
        self::assertSame(
            [CacheConfig::class => (new CacheConfigProvider())->getCacheConfig()],
            $container->get('config')
        );
        self::assertInstanceOf(CacheConfig::class, $container->get(CacheConfig::class));
        self::assertInstanceOf(ArrayAdapter::class, $container->get(CacheItemPoolInterface::class));
    }
}
