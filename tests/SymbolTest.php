<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\Symbol;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\PreserveAspectRatio;
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Symbol} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Symbol::tag()}.
 *
 * {@see Symbol} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class SymbolTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol aria-pressed="true">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol data-value="value">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol class="value">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol>
            Content
            </symbol>
            HTML,
            Symbol::tag()->begin() . 'Content' . Symbol::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol class="icon-template">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->class('icon-template')
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol>
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol data-value="test-value">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol height="10">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->height(10)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol id="myDot">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->id('myDot')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol lang="es">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol opacity="0.5">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatio(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol preserveAspectRatio="xMidYMid meet">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol preserveAspectRatio="xMinYMin slice">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->preserveAspectRatio(PreserveAspectRatio::X_MIN_Y_MIN_SLICE)
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute using enum.",
        );
    }

    public function testRenderWithRefX(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol refX="5">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol refY="2.5">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol role="banner">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol role="banner">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol style='test-value'>
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol tabindex="3">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol class="default-class">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol>
            value
            </symbol>
            HTML,
            (string) Symbol::tag()->content('value'),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol transform="rotate(45)">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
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
            <symbol class="from-theme" id="id-user">
            value
            </symbol>
            HTML,
            Symbol::tag()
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
            <symbol viewBox="0 0 2 2">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->viewBox('0 0 2 2')
                ->render(),
            "Failed asserting that element renders correctly with 'viewBox' attribute.",
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol width="10">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->width(10)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol x="10">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->x('10')
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <symbol y="20">
            value
            </symbol>
            HTML,
            Symbol::tag()
                ->content('value')
                ->y('20')
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $symbol = Symbol::tag();

        self::assertNotSame(
            $symbol,
            $symbol->height(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->preserveAspectRatio(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->refX(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->refY(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->viewBox(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->width(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $symbol,
            $symbol->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
