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


namespace Rekalogika\Rekapager\Tests\App\PageIdentifier;

use Rekalogika\Contracts\Rekapager\PageIdentifierEncoderInterface;

/**
 * @implements PageIdentifierEncoderInterface<CustomPageIdentifier>
 */
final class CustomPageIdentifierEncoder implements PageIdentifierEncoderInterface
{
    #[\Override]
    public function encode(object $identifier): string
    {
        return $identifier->value;
    }

    #[\Override]
    public function decode(string $encoded): object
    {
        return new CustomPageIdentifier($encoded);
    }

    #[\Override]
    public static function getIdentifierClass(): string
    {
        return CustomPageIdentifier::class;
    }
}
