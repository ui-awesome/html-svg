<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Ellipse;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Ellipse} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Ellipse::tag()}.
 *
 * {@see Ellipse} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class EllipseTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse aria-pressed="true"/>
            HTML,
            Ellipse::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse data-value="value"/>
            HTML,
            Ellipse::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Ellipse::tag()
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
            <ellipse class="value"/>
            HTML,
            Ellipse::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse class="value"/>
            HTML,
            Ellipse::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithCx(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse cx="100"/>
            HTML,
            Ellipse::tag()
                ->cx(100)
                ->render(),
            "Failed asserting that element renders correctly with 'cx' attribute.",
        );
    }

    public function testRenderWithCy(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse cy="150"/>
            HTML,
            Ellipse::tag()
                ->cy(150)
                ->render(),
            "Failed asserting that element renders correctly with 'cy' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse data-value="test-value"/>
            HTML,
            Ellipse::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse fill="#ff0000"/>
            HTML,
            Ellipse::tag()
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse fill-opacity="0.7"/>
            HTML,
            Ellipse::tag()
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse fill-rule="evenodd"/>
            HTML,
            Ellipse::tag()
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse fill-rule="nonzero"/>
            HTML,
            Ellipse::tag()
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse id="test-id"/>
            HTML,
            Ellipse::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse lang="es"/>
            HTML,
            Ellipse::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse opacity="0.5"/>
            HTML,
            Ellipse::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPathLength(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse pathLength="200"/>
            HTML,
            Ellipse::tag()
                ->pathLength(200)
                ->render(),
            "Failed asserting that element renders correctly with 'pathLength' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse role="banner"/>
            HTML,
            Ellipse::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse role="banner"/>
            HTML,
            Ellipse::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRx(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse rx="80"/>
            HTML,
            Ellipse::tag()
                ->rx(80)
                ->render(),
            "Failed asserting that element renders correctly with 'rx' attribute.",
        );
    }

    public function testRenderWithRy(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse ry="40"/>
            HTML,
            Ellipse::tag()
                ->ry(40)
                ->render(),
            "Failed asserting that element renders correctly with 'ry' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke="#00ff00"/>
            HTML,
            Ellipse::tag()
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-dasharray="5,5"/>
            HTML,
            Ellipse::tag()
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-linecap="round"/>
            HTML,
            Ellipse::tag()
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-linecap="square"/>
            HTML,
            Ellipse::tag()
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-linejoin="round"/>
            HTML,
            Ellipse::tag()
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-linejoin="round"/>
            HTML,
            Ellipse::tag()
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-miterlimit="10"/>
            HTML,
            Ellipse::tag()
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-opacity="0.8"/>
            HTML,
            Ellipse::tag()
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse stroke-width="2"/>
            HTML,
            Ellipse::tag()
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse style='test-value'/>
            HTML,
            Ellipse::tag()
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
            <ellipse class="default-class" title="default-title"/>
            HTML,
            Ellipse::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse/>
            HTML,
            (string) Ellipse::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <ellipse transform="rotate(45)"/>
            HTML,
            Ellipse::tag()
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
            <ellipse class="from-theme" id="id-user"/>
            HTML,
            Ellipse::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $ellipse = Ellipse::tag();

        self::assertNotSame(
            $ellipse,
            $ellipse->cx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->cy(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->pathLength(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->rx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->ry(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $ellipse,
            $ellipse->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
