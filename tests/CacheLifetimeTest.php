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
use MentorDosNerds\Cache\Factory\ArrayAdapterFactory;
use MentorDosNerds\Cache\Factory\CacheConfigFactory;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

final class CacheLifetimeTest extends TestCase
{
    public function testConfiguredLifetimeReachesTheAdapter(): void
    {
        foreach ([60, 0, null] as $lifetime) {
            $settings = (new CacheConfigProvider())->getCacheConfig();
            if ($lifetime === null) {
                unset($settings['default_lifetime']);
            } else {
                $settings['default_lifetime'] = $lifetime;
            }
            $container = $this->createStub(ContainerInterface::class);
            $container->method('has')->willReturnCallback(static fn (string $id): bool => $id === 'config');
            $container->method('get')->willReturnCallback(static fn (string $id): array => [CacheConfig::class => $settings]);
            $config = (new CacheConfigFactory())($container);
            self::assertSame($lifetime ?? 0, $config->getDefaultLifetime());

            $adapterContainer = $this->createStub(ContainerInterface::class);
            $adapterContainer->method('get')->willReturn($config);
            $adapter = (new ArrayAdapterFactory())($adapterContainer);
            $property = new ReflectionProperty($adapter, 'defaultLifetime');
            self::assertSame($lifetime ?? 0, $property->getValue($adapter));
        }
    }
}
