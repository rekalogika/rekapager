<?php

declare(strict_types=1);

/*
 * This file is part of rekalogika/rekapager package.
 *
 * (c) Priyadi Iman Nurcahyo <https://rekalogika.dev>
 *
 * For the full copyright and license information, please view the LICENSE file
 * that was distributed with this source code.
 */

namespace Rekalogika\Rekapager\Symfony;

use Rekalogika\Rekapager\Symfony\DependencyInjection\PageIdentifierEncoderIndexPass;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class RekapagerSymfonyBridge
{
    private function __construct() {}

    public static function loadServices(ContainerBuilder $container): void
    {
        $loader = new PhpFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../config'),
        );

        $loader->load('encoders.php');
    }

    /**
     * Registers the compiler passes required by the services loaded in
     * `loadServices()`. Must be called from a bundle's `build()` method. Safe
     * to call more than once.
     */
    public static function registerCompilerPasses(ContainerBuilder $container): void
    {
        foreach ($container->getCompilerPassConfig()->getPasses() as $pass) {
            if ($pass instanceof PageIdentifierEncoderIndexPass) {
                return;
            }
        }

        $container->addCompilerPass(new PageIdentifierEncoderIndexPass());
    }
}
