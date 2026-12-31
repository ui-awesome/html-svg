<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\RadialGradient;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{CoordinateUnits, SpreadMethod, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see RadialGradient} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for
 * {@see RadialGradient::tag()}.
 *
 * {@see RadialGradient} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('radialGradient')]
final class RadialGradientTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient aria-pressed="true">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient data-value="value">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient class="value">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient>
            Content
            </radialGradient>
            HTML,
            RadialGradient::tag()->begin() . 'Content' . RadialGradient::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient class="gradient-style">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient>
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithCx(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient cx="50%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->cx('50%')
                ->render(),
            "Failed asserting that element renders correctly with 'cx' attribute.",
        );
    }

    public function testRenderWithCy(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient cy="50%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->cy('50%')
                ->render(),
            "Failed asserting that element renders correctly with 'cy' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient data-value="test-value">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFr(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient fr="10%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->fr('10%')
                ->render(),
            "Failed asserting that element renders correctly with 'fr' attribute.",
        );
    }

    public function testRenderWithFx(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient fx="60%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->fx('60%')
                ->render(),
            "Failed asserting that element renders correctly with 'fx' attribute.",
        );
    }

    public function testRenderWithFy(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient fy="60%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->fy('60%')
                ->render(),
            "Failed asserting that element renders correctly with 'fy' attribute.",
        );
    }

    public function testRenderWithGradientTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient gradientTransform="rotate(90)">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient gradientUnits="userSpaceOnUse">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient gradientUnits="objectBoundingBox">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->gradientUnits(CoordinateUnits::OBJECT_BOUNDING_BOX)
                ->render(),
            "Failed asserting that element renders correctly with 'gradientUnits' attribute using enum.",
        );
    }

    public function testRenderWithHref(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient href="#myGradient">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->href('#myGradient')
                ->render(),
            "Failed asserting that element renders correctly with 'href' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient id="gradient1">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient lang="es">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->lang('es')->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient opacity="0.5">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithR(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient r="50%">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->content('value')
                ->r('50%')
                ->render(),
            "Failed asserting that element renders correctly with 'r' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient role="banner">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient spreadMethod="reflect">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient spreadMethod="repeat">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient style='test-value'>
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient tabindex="3">
            value
            </radialGradient>
            HTML,
            RadialGradient::tag()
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
            <radialGradient class="default-class">
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <radialGradient>
            value
            </radialGradient>
            HTML,
            (string) RadialGradient::tag()->content('value'),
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
            <radialGradient class="from-theme" id="id-user">
            </radialGradient>
            HTML,
            RadialGradient::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $gradient = RadialGradient::tag();

        self::assertNotSame(
            $gradient,
            $gradient->cx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->cy(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->fx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->fy(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->fr(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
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
            $gradient->href(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->r(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $gradient,
            $gradient->spreadMethod(null),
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

        RadialGradient::tag()->gradientUnits('invalid-value');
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

        RadialGradient::tag()->spreadMethod('invalid-value');
    }
}
