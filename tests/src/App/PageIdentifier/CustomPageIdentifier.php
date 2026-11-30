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

/**
 * A page identifier used to test that a custom encoder registered only
 * through autoconfiguration is found by the encoder locator.
 */
final readonly class CustomPageIdentifier
{
    public function __construct(public string $value) {}
}
