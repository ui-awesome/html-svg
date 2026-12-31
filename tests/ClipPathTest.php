<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\ClipPath;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{CoordinateUnits, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see ClipPath} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see ClipPath::tag()}.
 *
 * {@see ClipPath} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class ClipPathTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath aria-pressed="true">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath data-value="value">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath class="value">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath>
            Content
            </clipPath>
            HTML,
            ClipPath::tag()->begin() . 'Content' . ClipPath::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath class="value">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->class('value')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithClipPathUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath clipPathUnits="userSpaceOnUse">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->clipPathUnits('userSpaceOnUse')
                ->render(),
            "Failed asserting that element renders correctly with 'clipPathUnits' attribute.",
        );
    }

    public function testRenderWithClipPathUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath clipPathUnits="objectBoundingBox">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->clipPathUnits(CoordinateUnits::OBJECT_BOUNDING_BOX)
                ->render(),
            "Failed asserting that element renders correctly with 'clipPathUnits' attribute using enum.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath>
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath data-value="test-value">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath id="test-id">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath lang="es">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath opacity="0.5">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath role="banner">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath role="banner">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath style='test-value'>
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath tabindex="3">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath class="default-class">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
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
            <clipPath>
            value
            </clipPath>
            HTML,
            (string) ClipPath::tag()->content('value'),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <clipPath transform="rotate(45)">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->content('value')
                ->transform('rotate(45)')
                ->render(),
            "Failed asserting that element renders correctly with 'transform' attribute.",
        );
    }

    public function testRenderWithUserOverridesTheme(): void
    {
        $theme = Theme::compose()->with(Part::ELEMENT, ['class' => 'from-theme', 'id' => 'id-theme']);

        self::assertEquals(
            <<<HTML
            <clipPath class="from-theme" id="id-user">
            value
            </clipPath>
            HTML,
            ClipPath::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->content('value')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $clipPath = ClipPath::tag();

        self::assertNotSame(
            $clipPath,
            $clipPath->clipPathUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $clipPath,
            $clipPath->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $clipPath,
            $clipPath->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingClipPathUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::CLIP_PATH_UNITS->value,
                implode("', '", Enum::normalizeStringArray(CoordinateUnits::cases())),
            ),
        );

        ClipPath::tag()->clipPathUnits('invalid-value');
    }
}
