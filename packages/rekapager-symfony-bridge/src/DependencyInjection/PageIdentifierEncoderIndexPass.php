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

namespace Rekalogika\Rekapager\Symfony\DependencyInjection;

use Rekalogika\Contracts\Rekapager\PageIdentifierEncoderInterface;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

/**
 * Copies the result of `PageIdentifierEncoderInterface::getIdentifierClass()`
 * into the `identifier_class` attribute of each page identifier encoder tag,
 * so the encoder locator can be indexed by `indexAttribute` instead of the
 * deprecated `defaultIndexMethod`.
 */
final class PageIdentifierEncoderIndexPass implements CompilerPassInterface
{
    public const TAG = 'rekalogika.rekapager.page_identifier_encoder';

    public const INDEX_ATTRIBUTE = 'identifier_class';

    #[\Override]
    public function process(ContainerBuilder $container): void
    {
        foreach ($container->findTaggedServiceIds(self::TAG) as $id => $tags) {
            $definition = $container->findDefinition($id);
            $class = $this->resolveClass($container, $id, $definition);

            if (!is_a($class, PageIdentifierEncoderInterface::class, true)) {
                throw new InvalidArgumentException(\sprintf(
                    'Service "%s" is tagged "%s" but its class "%s" does not implement "%s".',
                    $id,
                    self::TAG,
                    $class,
                    PageIdentifierEncoderInterface::class,
                ));
            }

            $definition->clearTag(self::TAG);

            foreach ($tags as $attributes) {
                $attributes = \is_array($attributes) ? $attributes : [];
                $attributes[self::INDEX_ATTRIBUTE] ??= $class::getIdentifierClass();
                $definition->addTag(self::TAG, $attributes);
            }
        }
    }

    private function resolveClass(
        ContainerBuilder $container,
        string $id,
        Definition $definition,
    ): string {
        $class = $definition->getClass();

        // a child definition without its own class inherits it from its parent
        while (null === $class && $definition instanceof ChildDefinition) {
            $parent = $definition->getParent();

            if (!$container->has($parent)) {
                break;
            }

            $definition = $container->findDefinition($parent);
            $class = $definition->getClass();
        }

        $class = $container->getParameterBag()->resolveValue($class ?? $id);

        if (!\is_string($class)) {
            throw new InvalidArgumentException(\sprintf(
                'Unable to determine the class of service "%s" tagged "%s".',
                $id,
                self::TAG,
            ));
        }

        return $class;
    }
}
