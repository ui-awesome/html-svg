<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\Pattern;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{CoordinateUnits, PreserveAspectRatio, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Pattern} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Pattern::tag()}.
 *
 * {@see Pattern} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class PatternTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern aria-pressed="true">
            value
            </pattern>
            HTML,
            Pattern::tag()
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
            <pattern data-value="value">
            value
            </pattern>
            HTML,
            Pattern::tag()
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
            <pattern aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </pattern>
            HTML,
            Pattern::tag()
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
            <pattern class="value">
            value
            </pattern>
            HTML,
            Pattern::tag()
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
            <pattern>
            Content
            </pattern>
            HTML,
            Pattern::tag()->begin() . 'Content' . Pattern::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern class="value">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->class('value')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern>
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern data-value="test-value">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern height="120%">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->height('120%')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithHref(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern href="#myPattern">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->href('#myPattern')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'href' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern id="test-id">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern lang="es">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithPatternContentUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern patternContentUnits="userSpaceOnUse">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->patternContentUnits('userSpaceOnUse')
                ->render(),
            "Failed asserting that element renders correctly with 'patternContentUnits' attribute.",
        );
    }

    public function testRenderWithPatternContentUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern patternContentUnits="objectBoundingBox">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->patternContentUnits(CoordinateUnits::OBJECT_BOUNDING_BOX)
                ->render(),
            "Failed asserting that element renders correctly with 'patternContentUnits' attribute using enum.",
        );
    }

    public function testRenderWithPatternTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern patternTransform="rotate(90)">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->patternTransform('rotate(90)')
                ->render(),
            "Failed asserting that element renders correctly with 'patternTransform' attribute.",
        );
    }

    public function testRenderWithPatternUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern patternUnits="objectBoundingBox">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->patternUnits('objectBoundingBox')
                ->render(),
            "Failed asserting that element renders correctly with 'patternUnits' attribute.",
        );
    }

    public function testRenderWithPatternUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern patternUnits="userSpaceOnUse">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->patternUnits(CoordinateUnits::USER_SPACE_ON_USE)
                ->render(),
            "Failed asserting that element renders correctly with 'patternUnits' attribute using enum.",
        );
    }

    public function testRenderWithPreserveAspectRatio(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern preserveAspectRatio="xMidYMid meet">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->preserveAspectRatio('xMidYMid meet')
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatioUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern preserveAspectRatio="xMinYMin slice">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->preserveAspectRatio(PreserveAspectRatio::X_MIN_Y_MIN_SLICE)
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute using enum.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern role="banner">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern role="banner">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern style='test-value'>
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->style('test-value')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTabindex(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern tabindex="3">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->tabIndex(3)
                ->render(),
            "Failed asserting that element renders correctly with 'tabindex' attribute.",
        );
    }

    public function testRenderWithTheme(): void
    {
        $theme = Theme::compose()->with(Part::ELEMENT, ['class' => 'default-class']);

        self::assertEquals(
            <<<HTML
            <pattern class="default-class">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->theme($theme, Part::ELEMENT)
                ->content('value')
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern>
            value
            </pattern>
            HTML,
            (string) Pattern::tag()->content('value'),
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
            <pattern class="from-theme" id="id-user">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->content('value')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testRenderWithViewBox(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern viewBox="0 0 100 100">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->content('value')
                ->viewBox('0 0 100 100')
                ->render(),
            "Failed asserting that element renders correctly with 'viewBox' attribute.",
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern width="120%">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->width('120%')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern x="-10%">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->x('-10%')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <pattern y="-10%">
            value
            </pattern>
            HTML,
            Pattern::tag()
                ->y('-10%')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $pattern = Pattern::tag();

        self::assertNotSame(
            $pattern,
            $pattern->height(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->href(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->patternContentUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->patternTransform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->patternUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->preserveAspectRatio(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->viewBox(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->width(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $pattern,
            $pattern->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingPatternContentUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::PATTERN_CONTENT_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        Pattern::tag()->patternContentUnits('invalid-value');
    }

    public function testThrowInvalidArgumentExceptionForSettingPatternUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::PATTERN_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        Pattern::tag()->patternUnits('invalid-value');
    }
}
