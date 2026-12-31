<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Line;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Line} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Line::tag()}.
 *
 * {@see Line} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class LineTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <line aria-pressed="true"/>
            HTML,
            Line::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <line data-value="value"/>
            HTML,
            Line::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <line aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Line::tag()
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
            <line class="value"/>
            HTML,
            Line::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <line class="value"/>
            HTML,
            Line::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <line data-value="test-value"/>
            HTML,
            Line::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <line fill="#ff0000"/>
            HTML,
            Line::tag()
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <line fill-opacity="0.7"/>
            HTML,
            Line::tag()
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <line fill-rule="evenodd"/>
            HTML,
            Line::tag()
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <line fill-rule="nonzero"/>
            HTML,
            Line::tag()
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <line id="test-id"/>
            HTML,
            Line::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <line lang="es"/>
            HTML,
            Line::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <line opacity="0.5"/>
            HTML,
            Line::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPathLength(): void
    {
        self::assertEquals(
            <<<HTML
            <line pathLength="200"/>
            HTML,
            Line::tag()
                ->pathLength(200)
                ->render(),
            "Failed asserting that element renders correctly with 'pathLength' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <line role="banner"/>
            HTML,
            Line::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <line role="banner"/>
            HTML,
            Line::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke="#00ff00"/>
            HTML,
            Line::tag()
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-dasharray="5,5"/>
            HTML,
            Line::tag()
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-linecap="round"/>
            HTML,
            Line::tag()
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-linecap="square"/>
            HTML,
            Line::tag()
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-linejoin="round"/>
            HTML,
            Line::tag()
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-linejoin="round"/>
            HTML,
            Line::tag()
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-miterlimit="10"/>
            HTML,
            Line::tag()
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-opacity="0.8"/>
            HTML,
            Line::tag()
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <line stroke-width="2"/>
            HTML,
            Line::tag()
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <line style='test-value'/>
            HTML,
            Line::tag()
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
            <line class="default-class" title="default-title"/>
            HTML,
            Line::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <line/>
            HTML,
            (string) Line::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <line transform="rotate(45)"/>
            HTML,
            Line::tag()->transform('rotate(45)')->render(),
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
            <line class="from-theme" id="id-user"/>
            HTML,
            Line::tag()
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
            <line x1="10"/>
            HTML,
            Line::tag()
                ->x1(10)
                ->render(),
            "Failed asserting that element renders correctly with 'x1' attribute.",
        );
    }

    public function testRenderWithX2(): void
    {
        self::assertEquals(
            <<<HTML
            <line x2="100"/>
            HTML,
            Line::tag()
                ->x2(100)
                ->render(),
            "Failed asserting that element renders correctly with 'x2' attribute.",
        );
    }

    public function testRenderWithY1(): void
    {
        self::assertEquals(
            <<<HTML
            <line y1="20"/>
            HTML,
            Line::tag()
                ->y1(20)
                ->render(),
            "Failed asserting that element renders correctly with 'y1' attribute.",
        );
    }

    public function testRenderWithY2(): void
    {
        self::assertEquals(
            <<<HTML
            <line y2="200"/>
            HTML,
            Line::tag()
                ->y2(200)
                ->render(),
            "Failed asserting that element renders correctly with 'y2' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $line = Line::tag();

        self::assertNotSame(
            $line,
            $line->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->x1(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->x2(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->y1(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $line,
            $line->y2(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
