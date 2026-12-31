<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\Filter;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{CoordinateUnits, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Filter} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Filter::tag()}.
 *
 * {@see Filter} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class FilterTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <filter aria-pressed="true">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter data-value="value">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter class="value">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter>
            Content
            </filter>
            HTML,
            Filter::tag()->begin() . 'Content' . Filter::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <filter class="value">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter>
            value
            </filter>
            HTML,
            Filter::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <filter data-value="test-value">
            value
            </filter>
            HTML,
            Filter::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFilterUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <filter filterUnits="userSpaceOnUse">
            value
            </filter>
            HTML,
            Filter::tag()
                ->filterUnits('userSpaceOnUse')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'filterUnits' attribute.",
        );
    }

    public function testRenderWithFilterUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <filter filterUnits="userSpaceOnUse">
            value
            </filter>
            HTML,
            Filter::tag()
                ->filterUnits(CoordinateUnits::USER_SPACE_ON_USE)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'filterUnits' attribute.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <filter height="100">
            value
            </filter>
            HTML,
            Filter::tag()
                ->height('100')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <filter id="test-id">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter lang="es">
            value
            </filter>
            HTML,
            Filter::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithPrimitiveUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <filter primitiveUnits="objectBoundingBox">
            value
            </filter>
            HTML,
            Filter::tag()
                ->primitiveUnits('objectBoundingBox')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'primitiveUnits' attribute.",
        );
    }

    public function testRenderWithPrimitiveUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <filter primitiveUnits="objectBoundingBox">
            value
            </filter>
            HTML,
            Filter::tag()
                ->primitiveUnits(CoordinateUnits::OBJECT_BOUNDING_BOX)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'primitiveUnits' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <filter role="banner">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter role="banner">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter style='test-value'>
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter tabindex="3">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter class="default-class">
            value
            </filter>
            HTML,
            Filter::tag()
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
            <filter>
            value
            </filter>
            HTML,
            (string) Filter::tag()->content('value'),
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
            <filter class="from-theme" id="id-user">
            value
            </filter>
            HTML,
            Filter::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->content('value')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <filter width="100">
            value
            </filter>
            HTML,
            Filter::tag()
                ->width('100')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <filter x="10">
            value
            </filter>
            HTML,
            Filter::tag()
                ->x('10')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <filter y="10">
            value
            </filter>
            HTML,
            Filter::tag()
                ->y('10')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $filter = Filter::tag();

        self::assertNotSame(
            $filter,
            $filter->filterUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $filter,
            $filter->height(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $filter,
            $filter->primitiveUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $filter,
            $filter->width(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $filter,
            $filter->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $filter,
            $filter->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingFilterUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::FILTER_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        Filter::tag()->filterUnits('invalid-value');
    }

    public function testThrowInvalidArgumentExceptionForSettingPrimitiveUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::PRIMITIVE_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        Filter::tag()->primitiveUnits('invalid-value');
    }
}
