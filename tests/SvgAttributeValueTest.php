<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\svg\internal\SvgSyntax;
use uiawesome\html\svg\tests\provider\SvgAttributeValueProvider;
use uiawesome\html\svg\Uses;

/**
 * Unit tests for the attribute values that {@see SvgSyntax} accepts and rejects.
 *
 * {@see SvgAttributeValueProvider} for test case data providers.
 */
#[Group('svg')]
final class SvgAttributeValueTest extends TestCase
{
    public function testRenderEmptyReference(): void
    {
        self::assertSame(
            '<use href=""/>',
            Uses::tag()->href('')->render(),
            'Empty URL refers to the document itself.',
        );
    }

    #[DataProviderExternal(SvgAttributeValueProvider::class, 'omitted')]
    public function testRenderOmitsEmptyValue(BaseTag $tag, string $method): void
    {
        $result = new ReflectionMethod($tag, $method)->invoke($tag, '');

        self::assertInstanceOf(
            $tag::class,
            $result,
            'Setter must return the tag.',
        );
        self::assertSame(
            $tag->render(),
            $result->render(),
            'Empty value must not be rendered.',
        );
    }

    #[DataProviderExternal(SvgAttributeValueProvider::class, 'valid')]
    public function testRenderValidValueAsWritten(
        BaseTag $tag,
        string $method,
        float|int|string $value,
        string $attribute,
    ): void {
        $result = new ReflectionMethod($tag, $method)->invoke($tag, $value);

        self::assertInstanceOf(
            $tag::class,
            $result,
            'Setter must return the tag.',
        );
        self::assertSame(
            [$attribute => $value],
            $result->getAttributes(),
            'Value must be stored as written.',
        );
    }

    #[DataProviderExternal(SvgAttributeValueProvider::class, 'invalid')]
    public function testThrowInvalidArgumentExceptionForInvalidValue(
        BaseTag $tag,
        string $method,
        float|int|string $value,
        string $attribute,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            "'{$value}'",
        );
        $this->expectExceptionMessageMatches(
            "/'{$attribute}'/",
        );

        new ReflectionMethod($tag, $method)->invoke($tag, $value);
    }
}
