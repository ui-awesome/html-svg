<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Circle;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Circle} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Circle::tag()}.
 *
 * {@see Circle} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class CircleTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <circle aria-pressed="true"/>
            HTML,
            Circle::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <circle data-value="value"/>
            HTML,
            Circle::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <circle aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Circle::tag()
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
            <circle class="value"/>
            HTML,
            Circle::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <circle class="value"/>
            HTML,
            Circle::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithCx(): void
    {
        self::assertEquals(
            <<<HTML
            <circle cx="100"/>
            HTML,
            Circle::tag()
                ->cx(100)
                ->render(),
            "Failed asserting that element renders correctly with 'cx' attribute.",
        );
    }

    public function testRenderWithCy(): void
    {
        self::assertEquals(
            <<<HTML
            <circle cy="150"/>
            HTML,
            Circle::tag()
                ->cy(150)
                ->render(),
            "Failed asserting that element renders correctly with 'cy' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <circle data-value="test-value"/>
            HTML,
            Circle::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <circle fill="#ff0000"/>
            HTML,
            Circle::tag()
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <circle fill-opacity="0.7"/>
            HTML,
            Circle::tag()
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <circle fill-rule="evenodd"/>
            HTML,
            Circle::tag()
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <circle fill-rule="nonzero"/>
            HTML,
            Circle::tag()
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <circle id="test-id"/>
            HTML,
            Circle::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <circle lang="es"/>
            HTML,
            Circle::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <circle opacity="0.5"/>
            HTML,
            Circle::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithR(): void
    {
        self::assertEquals(
            <<<HTML
            <circle r="50"/>
            HTML,
            Circle::tag()
                ->r(50)
                ->render(),
            "Failed asserting that element renders correctly with 'r' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <circle role="banner"/>
            HTML,
            Circle::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <circle role="banner"/>
            HTML,
            Circle::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke="#00ff00"/>
            HTML,
            Circle::tag()
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-dasharray="5,5"/>
            HTML,
            Circle::tag()
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-linecap="round"/>
            HTML,
            Circle::tag()
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-linecap="square"/>
            HTML,
            Circle::tag()
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-linejoin="round"/>
            HTML,
            Circle::tag()
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-linejoin="round"/>
            HTML,
            Circle::tag()
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-miterlimit="10"/>
            HTML,
            Circle::tag()
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-opacity="0.8"/>
            HTML,
            Circle::tag()
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <circle stroke-width="2"/>
            HTML,
            Circle::tag()
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <circle style='test-value'/>
            HTML,
            Circle::tag()
                ->style('test-value')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTheme(): void
    {
        $theme = Theme::compose()->with(Part::ELEMENT, ['class' => 'default-class', 'title' => 'default-title']);

        self::assertEquals(
            <<<HTML
            <circle class="default-class" title="default-title"/>
            HTML,
            Circle::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <circle/>
            HTML,
            (string) Circle::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <circle transform="rotate(45)"/>
            HTML,
            Circle::tag()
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
            <circle class="from-theme" id="id-user"/>
            HTML,
            Circle::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $circle = Circle::tag();

        self::assertNotSame(
            $circle,
            $circle->cx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->cy(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->r(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $circle,
            $circle->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
