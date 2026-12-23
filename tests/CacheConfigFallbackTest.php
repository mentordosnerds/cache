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

use Laminas\Config\Config;
use MentorDosNerds\Cache\Config\CacheConfig;
use MentorDosNerds\Cache\Factory\CacheConfigFactory;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;

final class CacheConfigFallbackTest extends TestCase
{
    public function testCanonicalConfigAndLaminasFallback(): void
    {
        $primary = ['adapter' => ArrayAdapter::class, 'namespace' => 'primary', 'directory' => '/primary'];
        $fallback = ['adapter' => FilesystemAdapter::class, 'namespace' => 'fallback', 'directory' => '/fallback'];
        $cases = [
            [['config' => [CacheConfig::class => $primary]], $primary],
            [[Config::class => new Config([CacheConfig::class => $fallback])], $fallback],
            [['config' => [CacheConfig::class => $primary], Config::class => new Config(['other' => true])], $primary],
            [['config' => [CacheConfig::class => []], Config::class => new Config([CacheConfig::class => $fallback])], $fallback],
            [['config' => [], Config::class => new Config([CacheConfig::class => $fallback])], $fallback],
        ];

        foreach ($cases as [$services, $expected]) {
            $container = $this->createStub(ContainerInterface::class);
            $container->method('has')->willReturnCallback(static fn (string $id): bool => isset($services[$id]));
            $container->method('get')->willReturnCallback(static fn (string $id) => $services[$id]);
            $config = (new CacheConfigFactory())($container);
            self::assertSame($expected['adapter'], $config->getAdapter());
            self::assertSame($expected['namespace'], $config->getNamespace());
            self::assertSame($expected['directory'], $config->getDirectory());
        }
    }
}
