<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Polygon;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Polygon} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Polygon::tag()}.
 *
 * {@see Polygon} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class PolygonTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon aria-pressed="true"/>
            HTML,
            Polygon::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon data-value="value"/>
            HTML,
            Polygon::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Polygon::tag()
                ->ariaAttributes(
                    [
                        'controls' => static fn(): string => 'modal-1',
                        'hidden' => false,
                        'label' => 'Close',
                    ],
                )
                ->render(),
            "Failed asserting that element renders correctly with 'ariaAttributes()' method.",
        );
    }

    public function testRenderWithAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon class="value"/>
            HTML,
            Polygon::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon class="value"/>
            HTML,
            Polygon::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon data-value="test-value"/>
            HTML,
            Polygon::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon fill="#ff0000"/>
            HTML,
            Polygon::tag()
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon fill-opacity="0.7"/>
            HTML,
            Polygon::tag()
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon fill-rule="evenodd"/>
            HTML,
            Polygon::tag()
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon fill-rule="nonzero"/>
            HTML,
            Polygon::tag()
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon id="test-id"/>
            HTML,
            Polygon::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon lang="es"/>
            HTML,
            Polygon::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon opacity="0.5"/>
            HTML,
            Polygon::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPathLength(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon pathLength="200"/>
            HTML,
            Polygon::tag()
                ->pathLength(200)
                ->render(),
            "Failed asserting that element renders correctly with 'pathLength' attribute.",
        );
    }

    public function testRenderWithPoints(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon points="0,100 50,25 50,75 100,0"/>
            HTML,
            Polygon::tag()
                ->points('0,100 50,25 50,75 100,0')
                ->render(),
            "Failed asserting that element renders correctly with 'points' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon role="banner"/>
            HTML,
            Polygon::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon role="banner"/>
            HTML,
            Polygon::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke="#00ff00"/>
            HTML,
            Polygon::tag()
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-dasharray="5,5"/>
            HTML,
            Polygon::tag()
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-linecap="round"/>
            HTML,
            Polygon::tag()
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-linecap="square"/>
            HTML,
            Polygon::tag()
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-linejoin="round"/>
            HTML,
            Polygon::tag()
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-linejoin="round"/>
            HTML,
            Polygon::tag()
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-miterlimit="10"/>
            HTML,
            Polygon::tag()
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-opacity="0.8"/>
            HTML,
            Polygon::tag()
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon stroke-width="2"/>
            HTML,
            Polygon::tag()
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon style='test-value'/>
            HTML,
            Polygon::tag()
                ->style('test-value')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTheme(): void
    {
        $theme = Theme::compose()->with(
            Part::ELEMENT,
            [
                'class' => 'default-class',
                'title' => 'default-title',
            ],
        );

        self::assertEquals(
            <<<HTML
            <polygon class="default-class" title="default-title"/>
            HTML,
            Polygon::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon/>
            HTML,
            (string) Polygon::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <polygon transform="rotate(45)"/>
            HTML,
            Polygon::tag()
                ->transform('rotate(45)')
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
            <polygon class="from-theme" id="id-user"/>
            HTML,
            Polygon::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $polygon = Polygon::tag();

        self::assertNotSame(
            $polygon,
            $polygon->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->pathLength(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->points(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polygon,
            $polygon->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
