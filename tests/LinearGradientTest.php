<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\LinearGradient;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{CoordinateUnits, SpreadMethod, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see LinearGradient} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for
 * {@see LinearGradient::tag()}.
 *
 * {@see LinearGradient} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('linearGradient')]
final class LinearGradientTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient aria-pressed="true">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->addAriaAttribute('pressed', true)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient data-value="value">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->addDataAttribute('value', 'value')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->ariaAttributes(
                    [
                        'controls' => static fn(): string => 'modal-1',
                        'hidden' => false,
                        'label' => 'Close',
                    ],
                )
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'ariaAttributes()' method.",
        );
    }

    public function testRenderWithAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient class="value">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->attributes(['class' => 'value'])
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithBeginEnd(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient>
            Content
            </linearGradient>
            HTML,
            LinearGradient::tag()->begin() . 'Content' . LinearGradient::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient class="gradient-style">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->class('gradient-style')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient>
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient data-value="test-value">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithGradientTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient gradientTransform="rotate(90)">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->gradientTransform('rotate(90)')
                ->render(),
            "Failed asserting that element renders correctly with 'gradientTransform' attribute.",
        );
    }

    public function testRenderWithGradientUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient gradientUnits="userSpaceOnUse">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->gradientUnits('userSpaceOnUse')
                ->render(),
            "Failed asserting that element renders correctly with 'gradientUnits' attribute.",
        );
    }

    public function testRenderWithGradientUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient gradientUnits="objectBoundingBox">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->gradientUnits(CoordinateUnits::OBJECT_BOUNDING_BOX)
                ->render(),
            "Failed asserting that element renders correctly with 'gradientUnits' attribute using enum.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient id="gradient1">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->id('gradient1')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient lang="es">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient role="banner">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->role('banner')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithSpreadMethod(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient spreadMethod="reflect">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->spreadMethod('reflect')
                ->render(),
            "Failed asserting that element renders correctly with 'spreadMethod' attribute.",
        );
    }

    public function testRenderWithSpreadMethodUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient spreadMethod="repeat">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->spreadMethod(SpreadMethod::REPEAT)
                ->render(),
            "Failed asserting that element renders correctly with 'spreadMethod' attribute using enum.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient style='test-value'>
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->style('test-value')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTabindex(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient tabindex="3">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->tabIndex(3)
                ->render(),
            "Failed asserting that element renders correctly with 'tabindex' attribute.",
        );
    }

    public function testRenderWithTheme(): void
    {
        $theme = Theme::compose()->with(
            Part::ELEMENT,
            ['class' => 'default-class'],
        );

        self::assertEquals(
            <<<HTML
            <linearGradient class="default-class">
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient>
            value
            </linearGradient>
            HTML,
            (string) LinearGradient::tag()->content('value'),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithUserOverridesTheme(): void
    {
        $theme = Theme::compose()->with(
            Part::ELEMENT,
            [
                'class' => 'from-theme',
                'id' => 'id-theme',
            ],
        );

        self::assertEquals(
            <<<HTML
            <linearGradient class="from-theme" id="id-user">
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testRenderWithX1(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient x1="0">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->x1('0')
                ->render(),
            "Failed asserting that element renders correctly with 'x1' attribute.",
        );
    }

    public function testRenderWithX2(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient x2="100%">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->x2('100%')
                ->render(),
            "Failed asserting that element renders correctly with 'x2' attribute.",
        );
    }

    public function testRenderWithY1(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient y1="0">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->y1('0')
                ->render(),
            "Failed asserting that element renders correctly with 'y1' attribute.",
        );
    }

    public function testRenderWithY2(): void
    {
        self::assertEquals(
            <<<HTML
            <linearGradient y2="100%">
            value
            </linearGradient>
            HTML,
            LinearGradient::tag()
                ->content('value')
                ->y2('100%')
                ->render(),
            "Failed asserting that element renders correctly with 'y2' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $gradient = LinearGradient::tag();

        self::assertNotSame(
            $gradient,
            $gradient->gradientUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->gradientTransform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->spreadMethod(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->x1(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->y1(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->x2(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->y2(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingGradientUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::GRADIENT_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        LinearGradient::tag()->gradientUnits('invalid-value');
    }

    public function testThrowInvalidArgumentExceptionForSettingSpreadMethodValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::SPREAD_METHOD->value,
                implode("', '", Enum::normalizeStringArray(SpreadMethod::cases())),
            ),
        );

        LinearGradient::tag()->spreadMethod('invalid-value');
    }
}
