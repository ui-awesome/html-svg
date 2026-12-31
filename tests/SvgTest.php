<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use uiawesome\html\core\attribute\values\Role;
use uiawesome\html\svg\exception\Message;
use uiawesome\html\svg\Svg;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\{FillRule, PreserveAspectRatio, StrokeLineCap, StrokeLineJoin};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Svg} element rendering, file loading, and attribute handling.
 *
 * Verifies rendered output, file loading behavior, theme precedence, immutability, and validation behavior for
 * {@see Svg::tag()}.
 *
 * {@see Svg} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class SvgTest extends TestCase
{
    public function testIconPathReturnsAbsolutePathFromCollectionReference(): void
    {
        self::assertSame(
            dirname(__DIR__) . '/assets/icons/Bootstrap5/globe.svg',
            Svg::iconPath('Bootstrap5:globe'),
            "Failed asserting that 'iconPath()' returns the absolute path resolved from 'Collection:name'.",
        );
    }

    public function testIconReturnsSvgInstanceWithResolvedFilePath(): void
    {
        self::assertSame(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" id="test"><path fill-rule="evenodd" d="M8.64 4.737A7.97 7.97 0 0 1 12 4a7.997 7.997 0 0 1 6.933 4.006h-.738c-.65 0-1.177.25-1.177.9 0 .33 0 2.04-2.026 2.008-1.972 0-1.972-1.732-1.972-2.008 0-1.429-.787-1.65-1.752-1.923-.374-.105-.774-.218-1.166-.411-1.004-.497-1.347-1.183-1.461-1.835ZM6 4a10.06 10.06 0 0 0-2.812 3.27A9.956 9.956 0 0 0 2 12c0 5.289 4.106 9.619 9.304 9.976l.054.004a10.12 10.12 0 0 0 1.155.007h.002a10.024 10.024 0 0 0 1.5-.19 9.925 9.925 0 0 0 2.259-.754 10.041 10.041 0 0 0 4.987-5.263A9.917 9.917 0 0 0 22 12a10.025 10.025 0 0 0-.315-2.5A10.001 10.001 0 0 0 12 2a9.964 9.964 0 0 0-6 2Zm13.372 11.113a2.575 2.575 0 0 0-.75-.112h-.217A3.405 3.405 0 0 0 15 18.405v1.014a8.027 8.027 0 0 0 4.372-4.307ZM12.114 20H12A8 8 0 0 1 5.1 7.95c.95.541 1.421 1.537 1.835 2.415.209.441.403.853.637 1.162.54.712 1.063 1.019 1.591 1.328.52.305 1.047.613 1.6 1.316 1.44 1.825 1.419 4.366 1.35 5.828Z" clip-rule="evenodd"/></svg>
            HTML,
            Svg::icon('Bootstrap5:globe')
                ->id('test')
                ->render(),
            "Failed asserting that 'icon()' returns an Svg instance that inlines the resolved SVG file.",
        );
    }

    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <svg aria-pressed="true">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg data-value="value">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg class="value">
            value
            </svg>
            HTML,
            Svg::tag()
                ->attributes(['class' => 'value'])
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithAutofocus(): void
    {
        self::assertEquals(
            <<<HTML
            <svg autofocus>
            value
            </svg>
            HTML,
            Svg::tag()
                ->autofocus(true)
                ->content('value')
                ->render(),
            "Failed asserting that element renders correctly with 'autofocus' attribute.",
        );
    }

    public function testRenderWithBeginEnd(): void
    {
        self::assertEquals(
            <<<HTML
            <svg>
            Content
            </svg>
            HTML,
            Svg::tag()->begin() . 'Content' . Svg::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <svg class="value">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg>
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <svg data-value="test-value">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithEmptySvgFileAndTitle(): void
    {
        self::assertEquals(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><title>Appended Title</title></svg>
            HTML,
            Svg::tag()
                ->filePath(__DIR__ . '/support/stub/empty.svg')
                ->title('Appended Title')
                ->render(),
            "Failed asserting that element renders correctly with empty SVG file and 'title' attribute.",
        );
    }

    public function testRenderWithFilePath(): void
    {
        self::assertEquals(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 640 512"><path d="M320 104.5c171.4 0 303.2 72.2 303.2 151.5S491.3 407.5 320 407.5c-171.4 0-303.2-72.2-303.2-151.5S148.7 104.5 320 104.5m0-16.8C143.3 87.7 0 163 0 256s143.3 168.3 320 168.3S640 349 640 256 496.7 87.7 320 87.7zM218.2 242.5c-7.9 40.5-35.8 36.3-70.1 36.3l13.7-70.6c38 0 63.8-4.1 56.4 34.3zM97.4 350.3h36.7l8.7-44.8c41.1 0 66.6 3 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7h-70.7L97.4 350.3zm185.7-213.6h36.5l-8.7 44.8c31.5 0 60.7-2.3 74.8 10.7 14.8 13.6 7.7 31-8.3 113.1h-37c15.4-79.4 18.3-86 12.7-92-5.4-5.8-17.7-4.6-47.4-4.6l-18.8 96.6h-36.5l32.7-168.6zM505 242.5c-8 41.1-36.7 36.3-70.1 36.3l13.7-70.6c38.2 0 63.8-4.1 56.4 34.3zM384.2 350.3H421l8.7-44.8c43.2 0 67.1 2.5 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7H417l-32.8 168.7z"/></svg>
            HTML,
            Svg::tag()
                ->filePath(__DIR__ . '/support/stub/php.svg')
                ->render(),
            "Failed asserting that element renders correctly with 'filePath()' method.",
        );
    }

    public function testRenderWithFilePathAndBooleanAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 640 512" autofocus="autofocus"><path d="M320 104.5c171.4 0 303.2 72.2 303.2 151.5S491.3 407.5 320 407.5c-171.4 0-303.2-72.2-303.2-151.5S148.7 104.5 320 104.5m0-16.8C143.3 87.7 0 163 0 256s143.3 168.3 320 168.3S640 349 640 256 496.7 87.7 320 87.7zM218.2 242.5c-7.9 40.5-35.8 36.3-70.1 36.3l13.7-70.6c38 0 63.8-4.1 56.4 34.3zM97.4 350.3h36.7l8.7-44.8c41.1 0 66.6 3 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7h-70.7L97.4 350.3zm185.7-213.6h36.5l-8.7 44.8c31.5 0 60.7-2.3 74.8 10.7 14.8 13.6 7.7 31-8.3 113.1h-37c15.4-79.4 18.3-86 12.7-92-5.4-5.8-17.7-4.6-47.4-4.6l-18.8 96.6h-36.5l32.7-168.6zM505 242.5c-8 41.1-36.7 36.3-70.1 36.3l13.7-70.6c38.2 0 63.8-4.1 56.4 34.3zM384.2 350.3H421l8.7-44.8c43.2 0 67.1 2.5 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7H417l-32.8 168.7z"/></svg>
            HTML,
            Svg::tag()
                ->attributes(['autofocus' => true])
                ->filePath(__DIR__ . '/support/stub/php.svg')
                ->render(),
            "Failed asserting that element renders correctly with 'filePath()' method and boolean attributes.",
        );
    }

    public function testRenderWithFilePathAndSpecialCharactersInAttributes(): void
    {
        $specialChars = 'foo " bar & baz';

        $html = Svg::tag()
            ->attributes(['data-test' => $specialChars])
            ->filePath(__DIR__ . '/support/stub/php.svg')
            ->render();

        self::assertStringContainsString(
            'data-test="foo &quot; bar &amp; baz"',
            $html,
            'Failed asserting that special characters in attributes are properly encoded.',
        );
        self::assertStringNotContainsString(
            'data-test="foo &amp;quot; bar &amp;amp; baz"',
            $html,
            'Failed asserting that special characters in attributes are not double-encoded.',
        );
    }

    public function testRenderWithFilePathAndTitle(): void
    {
        self::assertEquals(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 640 512"><title>PHP Logo</title><path d="M320 104.5c171.4 0 303.2 72.2 303.2 151.5S491.3 407.5 320 407.5c-171.4 0-303.2-72.2-303.2-151.5S148.7 104.5 320 104.5m0-16.8C143.3 87.7 0 163 0 256s143.3 168.3 320 168.3S640 349 640 256 496.7 87.7 320 87.7zM218.2 242.5c-7.9 40.5-35.8 36.3-70.1 36.3l13.7-70.6c38 0 63.8-4.1 56.4 34.3zM97.4 350.3h36.7l8.7-44.8c41.1 0 66.6 3 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7h-70.7L97.4 350.3zm185.7-213.6h36.5l-8.7 44.8c31.5 0 60.7-2.3 74.8 10.7 14.8 13.6 7.7 31-8.3 113.1h-37c15.4-79.4 18.3-86 12.7-92-5.4-5.8-17.7-4.6-47.4-4.6l-18.8 96.6h-36.5l32.7-168.6zM505 242.5c-8 41.1-36.7 36.3-70.1 36.3l13.7-70.6c38.2 0 63.8-4.1 56.4 34.3zM384.2 350.3H421l8.7-44.8c43.2 0 67.1 2.5 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7H417l-32.8 168.7z"/></svg>
            HTML,
            Svg::tag()
                ->filePath(__DIR__ . '/support/stub/php.svg')
                ->title('PHP Logo')
                ->render(),
            "Failed asserting that element renders correctly with SVG file and 'title' attribute.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertEquals(
            <<<HTML
            <svg fill="#ff0000">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->fill('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFillOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <svg fill-opacity="0.7">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->fillOpacity('0.7')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-opacity' attribute.",
        );
    }

    public function testRenderWithFillRule(): void
    {
        self::assertEquals(
            <<<HTML
            <svg fill-rule="evenodd">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->fillRule('evenodd')
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithFillRuleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <svg fill-rule="nonzero">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->fillRule(FillRule::NONZERO)
                ->render(),
            "Failed asserting that element renders correctly with 'fill-rule' attribute.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <svg height="100">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->height('100')
                ->render(),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <svg id="test-id">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg lang="es">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg opacity="0.5">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg preserveAspectRatio="xMidYMid meet">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg preserveAspectRatio="xMinYMin slice">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->preserveAspectRatio(PreserveAspectRatio::X_MIN_Y_MIN_SLICE)
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <svg role="banner">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg role="banner">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke="#00ff00">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->stroke('#00ff00')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-dasharray="5,5">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeDashArray('5,5')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeLineCap(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-linecap="round">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeLineCap('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineCapUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-linecap="square">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeLineCap(StrokeLineCap::SQUARE)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linecap' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoin(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-linejoin="round">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeLineJoin('round')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeLineJoinUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-linejoin="round">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeLineJoin(StrokeLineJoin::ROUND)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-linejoin' attribute.",
        );
    }

    public function testRenderWithStrokeMiterlimit(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-miterlimit="10">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeMiterlimit(10)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-miterlimit' attribute.",
        );
    }

    public function testRenderWithStrokeOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-opacity="0.8">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeOpacity(0.8)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-opacity' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <svg stroke-width="2">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->strokeWidth('2')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <svg style='test-value'>
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg tabindex="3">
            value
            </svg>
            HTML,
            Svg::tag()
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
            [
                'class' => 'default-class',
                'title' => 'default-title',
            ],
        );

        self::assertEquals(
            <<<HTML
            <svg class="default-class">
            <title>
            default-title
            </title>
            value
            </svg>
            HTML,
            Svg::tag()
                ->theme($theme, Part::ELEMENT)
                ->content('value')
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithThemeVariant(): void
    {
        $theme = Theme::of(
            Part::class,
            static fn(Part $part): string => match ($part) {
                Part::ELEMENT => 'tag-secondary',
                Part::ICON => 'tag-primary',
            },
        );

        self::assertEquals(
            <<<HTML
            <svg class="tag-primary">
            value
            </svg>
            HTML,
            Svg::tag()
                ->theme($theme, Part::ICON)
                ->content('value')
                ->render(),
            'Failed asserting that variant-scoped theme recipes are applied correctly.',
        );
    }

    public function testRenderWithTitle(): void
    {
        self::assertEquals(
            <<<HTML
            <svg>
            <title>
            test-value
            </title>
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->title('test-value')
                ->render(),
            "Failed asserting that element renders correctly with 'title' attribute.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <svg>
            value
            </svg>
            HTML,
            (string) Svg::tag()->content('value'),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <svg transform="rotate(45)">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg class="from-theme" id="id-user">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg viewBox="0 0 100 100">
            value
            </svg>
            HTML,
            Svg::tag()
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
            <svg width="100">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->width('100')
                ->render(),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <svg x="10">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->x('10')
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithXmlns(): void
    {
        self::assertEquals(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg-custom">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->xmlns('http://www.w3.org/2000/svg-custom')
                ->render(),
            "Failed asserting that element renders correctly with 'xmlns' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <svg y="20">
            value
            </svg>
            HTML,
            Svg::tag()
                ->content('value')
                ->y('20')
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $svg = Svg::tag();

        self::assertNotSame(
            $svg,
            $svg->filePath(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->fill(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->fillOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->fillRule(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->preserveAspectRatio(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->stroke(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeDashArray(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeLineCap(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeLineJoin(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeMiterlimit(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->strokeWidth(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->viewBox(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->xmlns(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $svg,
            $svg->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceFileNotFound(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_FILE_NOT_FOUND->getMessage(
                'Bootstrap5:not-a-real-icon',
            ),
        );

        Svg::iconPath('Bootstrap5:not-a-real-icon');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceInRemovedFlowbiteCollection(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_FILE_NOT_FOUND->getMessage('Flowbite:globe'),
        );

        Svg::icon('Flowbite:globe');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceMissingSeparator(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage('Bootstrap5-globe'),
        );

        Svg::iconPath('Bootstrap5-globe');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithEmptyCollection(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage(':globe'),
        );

        Svg::iconPath(':globe');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage('Bootstrap5:'),
        );

        Svg::iconPath('Bootstrap5:');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithPathTraversalInCollection(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage('../Admin:globe'),
        );

        Svg::iconPath('../Admin:globe');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithPathTraversalInName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage(
                'Bootstrap5:../../etc/passwd',
            ),
        );

        Svg::iconPath('Bootstrap5:../../etc/passwd');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithTrailingCharacters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage('Bootstrap5:globe.svg'),
        );

        Svg::iconPath('Bootstrap5:globe.svg');
    }

    public function testThrowInvalidArgumentExceptionForIconReferenceWithTrailingNewline(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage("Bootstrap5:globe\n"),
        );

        Svg::iconPath("Bootstrap5:globe\n");
    }

    public function testThrowInvalidArgumentExceptionForSettingContent(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::CONTENT_AND_FILEPATH_CANNOT_BE_BOTH_EMPTY->getMessage(),
        );

        Svg::tag()
            ->content('')
            ->render();
    }

    public function testThrowInvalidArgumentExceptionForSettingFilePath(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::CONTENT_AND_FILEPATH_CANNOT_BE_BOTH_EMPTY->getMessage(),
        );

        Svg::tag()
            ->filePath('')
            ->render();
    }

    public function testThrowInvalidArgumentExceptionForSettingTitleValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::TITLE_ATTRIBUTE_MUST_BE_STRING_OR_NULL->getMessage(),
        );

        Svg::tag()
            ->attributes(['title' => []])
            ->content('value')
            ->render();
    }

    public function testThrowLogicExceptionWhenBeginIsCalledWithFilePath(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(
            Message::FILE_PATH_CANNOT_BEGIN->getMessage(),
        );

        Svg::tag()
            ->filePath(__DIR__ . '/support/stub/php.svg')
            ->begin();
    }

    public function testThrowRuntimeExceptionForSettingFileContainingXmlButNoSvgTag(): void
    {
        $filePath = __DIR__ . '/support/stub/no-svg-tag.svg';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            Message::FAILED_TO_SANITIZE_SVG->getMessage($filePath),
        );

        Svg::tag()
            ->filePath($filePath)
            ->render();
    }

    public function testThrowRuntimeExceptionForSettingFilePath(): void
    {
        $file = 'invalid-path.svg';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            Message::FAILED_TO_READ_FILE->getMessage($file),
        );

        Svg::tag()
            ->filePath($file)
            ->render();
    }

    public function testThrowRuntimeExceptionForSettingFileSvgFailedToRead(): void
    {
        $filePath = __DIR__ . '/support/stub/svg-failed.svg';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            Message::FAILED_TO_SANITIZE_SVG->getMessage($filePath),
        );

        Svg::tag()
            ->filePath($filePath)
            ->render();
    }
}
