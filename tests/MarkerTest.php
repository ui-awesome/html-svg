<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\Marker;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{MarkerUnits, Orient, PreserveAspectRatio, SvgAttribute};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Marker} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Marker::tag()}.
 *
 * {@see Marker} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class MarkerTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <marker aria-pressed="true">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker data-value="value">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker class="value">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker>
            Content
            </marker>
            HTML,
            Marker::tag()->begin() . 'Content' . Marker::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <marker class="arrow-marker">
            value
            </marker>
            HTML,
            Marker::tag()
                ->class('arrow-marker')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertEquals(
            <<<HTML
            <marker>
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <marker data-value="test-value">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker id="arrowhead">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->id('arrowhead')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <marker lang="es">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithMarkerHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <marker markerHeight="6">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->markerHeight(6)
                ->render(),
            "Failed asserting that element renders correctly with 'markerHeight' attribute.",
        );
    }

    public function testRenderWithMarkerUnits(): void
    {
        self::assertEquals(
            <<<HTML
            <marker markerUnits="userSpaceOnUse">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->markerUnits('userSpaceOnUse')
                ->render(),
            "Failed asserting that element renders correctly with 'markerUnits' attribute.",
        );
    }

    public function testRenderWithMarkerUnitsUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <marker markerUnits="strokeWidth">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->markerUnits(MarkerUnits::STROKE_WIDTH)
                ->render(),
            "Failed asserting that element renders correctly with 'markerUnits' attribute using enum.",
        );
    }

    public function testRenderWithMarkerWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <marker markerWidth="6">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->markerWidth(6)
                ->render(),
            "Failed asserting that element renders correctly with 'markerWidth' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <marker opacity="0.5">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->opacity(0.5)
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithOrient(): void
    {
        self::assertEquals(
            <<<HTML
            <marker orient="45">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->orient(45)
                ->render(),
            "Failed asserting that element renders correctly with 'orient' attribute using angle.",
        );
    }

    public function testRenderWithOrientUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <marker orient="auto-start-reverse">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->orient(Orient::AUTO_START_REVERSE)
                ->render(),
            "Failed asserting that element renders correctly with 'orient' attribute using enum.",
        );
    }

    public function testRenderWithPreserveAspectRatio(): void
    {
        self::assertEquals(
            <<<HTML
            <marker preserveAspectRatio="xMidYMid meet">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker preserveAspectRatio="none">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->preserveAspectRatio(PreserveAspectRatio::NONE)
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute using enum.",
        );
    }

    public function testRenderWithRefX(): void
    {
        self::assertEquals(
            <<<HTML
            <marker refX="5">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->refX(5)
                ->render(),
            "Failed asserting that element renders correctly with 'refX' attribute.",
        );
    }

    public function testRenderWithRefY(): void
    {
        self::assertEquals(
            <<<HTML
            <marker refY="2.5">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->refY(2.5)
                ->render(),
            "Failed asserting that element renders correctly with 'refY' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <marker role="banner">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker role="banner">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker style='test-value'>
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker tabindex="3">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker class="default-class">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker>
            value
            </marker>
            HTML,
            (string) Marker::tag()->content('value'),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <marker transform="scale(2)">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->transform('scale(2)')
                        ->render(),
            "Failed asserting that element renders correctly with 'transform' attribute.",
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
            <marker class="from-theme" id="id-user">
            value
            </marker>
            HTML,
            Marker::tag()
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
            <marker viewBox="0 0 10 10">
            value
            </marker>
            HTML,
            Marker::tag()
                ->content('value')
                ->viewBox('0 0 10 10')
                ->render(),
            "Failed asserting that element renders correctly with 'viewBox' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $marker = Marker::tag();

        self::assertNotSame(
            $marker,
            $marker->markerHeight(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->markerUnits(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->markerWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->orient(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->preserveAspectRatio(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->refX(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->refY(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $marker,
            $marker->viewBox(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingMarkerUnitsValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::MARKER_UNITS->value,
                implode("', '", Enum::normalizeStringArray(MarkerUnits::cases())),
            ),
        );

        Marker::tag()->markerUnits('invalid-value');
    }
}
