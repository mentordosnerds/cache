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
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

final class ConfigProviderDiscoveryTest extends TestCase
{
    public function testManifestProviderCanBeDiscoveredAndRegistersCacheFactories(): void
    {
        $manifest = json_decode(file_get_contents(dirname(__DIR__) . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);
        $provider = $manifest['extra']['laminas']['config-provider'];

        self::assertTrue(class_exists($provider));
        self::assertSame(CacheConfigProvider::class, $provider);
        $config = (new $provider())();
        self::assertSame(ArrayAdapter::class, $config[CacheConfig::class]['adapter']);
        self::assertArrayHasKey(CacheItemPoolInterface::class, $config['dependencies']['factories']);
        foreach ($config['dependencies']['factories'] as $factory) {
            self::assertIsCallable(new $factory());
        }
    }
}
