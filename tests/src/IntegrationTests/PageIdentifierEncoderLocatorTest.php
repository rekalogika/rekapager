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


namespace Rekalogika\Rekapager\Tests\IntegrationTests;

use PHPUnit\Framework\Attributes\DataProvider;
use Rekalogika\Rekapager\Contracts\PageIdentifierEncoderLocatorInterface;
use Rekalogika\Rekapager\Keyset\Contracts\KeysetPageIdentifier;
use Rekalogika\Rekapager\Keyset\PageIdentifierEncoder\SymfonySerializerKeysetPageIdentifierEncoder;
use Rekalogika\Rekapager\Offset\Contracts\PageNumber;
use Rekalogika\Rekapager\Offset\OffsetPageIdentifierEncoder;
use Rekalogika\Rekapager\Tests\App\PageIdentifier\CustomPageIdentifier;
use Rekalogika\Rekapager\Tests\App\PageIdentifier\CustomPageIdentifierEncoder;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class PageIdentifierEncoderLocatorTest extends KernelTestCase
{
    use RestoresErrorHandlersTrait;

    /**
     * @param class-string $identifierClass
     * @param class-string $encoderClass
     */
    #[DataProvider('provideEncoders')]
    public function testLocatorFindsEncoderByIdentifierClass(
        string $identifierClass,
        string $encoderClass,
    ): void {
        $locator = static::getContainer()->get(PageIdentifierEncoderLocatorInterface::class);
        self::assertInstanceOf(PageIdentifierEncoderLocatorInterface::class, $locator);

        $encoder = $locator->getPageIdentifierEncoder($identifierClass);
        self::assertInstanceOf($encoderClass, $encoder);
    }

    /**
     * @return iterable<string,array{class-string,class-string}>
     */
    public static function provideEncoders(): iterable
    {
        yield 'offset' => [PageNumber::class, OffsetPageIdentifierEncoder::class];
        yield 'keyset' => [KeysetPageIdentifier::class, SymfonySerializerKeysetPageIdentifierEncoder::class];
        yield 'autoconfigured' => [CustomPageIdentifier::class, CustomPageIdentifierEncoder::class];
    }
}
