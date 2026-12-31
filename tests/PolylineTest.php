<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Polyline;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Polyline} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Polyline::tag()}.
 *
 * {@see Polyline} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class PolylineTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline aria-pressed="true"/>
            HTML,
            Polyline::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline data-value="value"/>
            HTML,
            Polyline::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Polyline::tag()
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
            <polyline class="value"/>
            HTML,
            Polyline::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline class="value"/>
            HTML,
            Polyline::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline data-value="test-value"/>
            HTML,
            Polyline::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline fill="#ff0000"/>
            HTML,
            Polyline::tag()
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline fill-opacity="0.7"/>
            HTML,
            Polyline::tag()
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline fill-rule="evenodd"/>
            HTML,
            Polyline::tag()
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline fill-rule="nonzero"/>
            HTML,
            Polyline::tag()
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline id="test-id"/>
            HTML,
            Polyline::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline lang="es"/>
            HTML,
            Polyline::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline opacity="0.5"/>
            HTML,
            Polyline::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPathLength(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline pathLength="200"/>
            HTML,
            Polyline::tag()
                ->pathLength(200)
                ->render(),
            "Failed asserting that element renders correctly with 'pathLength' attribute.",
        );
    }

    public function testRenderWithPoints(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline points="0,100 50,25 50,75 100,0"/>
            HTML,
            Polyline::tag()
                ->points('0,100 50,25 50,75 100,0')
                ->render(),
            "Failed asserting that element renders correctly with 'points' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline role="banner"/>
            HTML,
            Polyline::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline role="banner"/>
            HTML,
            Polyline::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke="#00ff00"/>
            HTML,
            Polyline::tag()
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-dasharray="5,5"/>
            HTML,
            Polyline::tag()
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-linecap="round"/>
            HTML,
            Polyline::tag()
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-linecap="square"/>
            HTML,
            Polyline::tag()
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-linejoin="round"/>
            HTML,
            Polyline::tag()
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-linejoin="round"/>
            HTML,
            Polyline::tag()
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-miterlimit="10"/>
            HTML,
            Polyline::tag()
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-opacity="0.8"/>
            HTML,
            Polyline::tag()
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline stroke-width="2"/>
            HTML,
            Polyline::tag()
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline style='test-value'/>
            HTML,
            Polyline::tag()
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
            <polyline class="default-class" title="default-title"/>
            HTML,
            Polyline::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline/>
            HTML,
            (string) Polyline::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <polyline transform="rotate(45)"/>
            HTML,
            Polyline::tag()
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
            <polyline class="from-theme" id="id-user"/>
            HTML,
            Polyline::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $polyline = Polyline::tag();

        self::assertNotSame(
            $polyline,
            $polyline->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->pathLength(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->points(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $polyline,
            $polyline->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
