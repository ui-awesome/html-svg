<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\{Attribute, Decoding, ElementAttribute, Fetchpriority, Role};
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message as HelperMessage;
use uiawesome\html\svg\Image;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\values\PreserveAspectRatio;
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Image} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Image::tag()}.
 *
 * {@see Image} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class ImageTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <image aria-pressed="true"/>
            HTML,
            Image::tag()
                ->addAriaAttribute('pressed', true)
                ->render(),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <image data-value="value"/>
            HTML,
            Image::tag()
                ->addDataAttribute('value', 'value')
                ->render(),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <image aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            Image::tag()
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
            <image class="value"/>
            HTML,
            Image::tag()
                ->attributes(['class' => 'value'])
                ->render(),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <image class="value"/>
            HTML,
            Image::tag()
                ->class('value')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <image data-value="test-value"/>
            HTML,
            Image::tag()
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithDecoding(): void
    {
        self::assertEquals(
            <<<HTML
            <image decoding="async"/>
            HTML,
            Image::tag()
                ->decoding('async')
                ->render(),
            "Failed asserting that element renders correctly with 'decoding' attribute.",
        );
    }

    public function testRenderWithDecodingUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image decoding="sync"/>
            HTML,
            Image::tag()
                ->decoding(Decoding::SYNC)
                ->render(),
            "Failed asserting that element renders correctly with 'decoding' attribute.",
        );
    }

    public function testRenderWithFetchpriority(): void
    {
        self::assertEquals(
            <<<HTML
            <image fetchpriority="high"/>
            HTML,
            Image::tag()
                ->fetchpriority('high')
                ->render(),
            "Failed asserting that element renders correctly with 'fetchpriority' attribute.",
        );
    }

    public function testRenderWithFetchpriorityUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image fetchpriority="low"/>
            HTML,
            Image::tag()
                ->fetchpriority(Fetchpriority::LOW)
                ->render(),
            "Failed asserting that element renders correctly with 'fetchpriority' attribute.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <image height="200"/>
            HTML,
            Image::tag()
                ->height('200')
                ->render(),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithHref(): void
    {
        self::assertEquals(
            <<<HTML
            <image href="image.png"/>
            HTML,
            Image::tag()
                ->href('image.png')
                ->render(),
            "Failed asserting that element renders correctly with 'href' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <image id="test-id"/>
            HTML,
            Image::tag()
                ->id('test-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <image lang="es"/>
            HTML,
            Image::tag()
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <image opacity="0.5"/>
            HTML,
            Image::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatio(): void
    {
        self::assertEquals(
            <<<HTML
            <image preserveAspectRatio="xMidYMid meet"/>
            HTML,
            Image::tag()
                ->preserveAspectRatio('xMidYMid meet')
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatioUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image preserveAspectRatio="xMinYMin slice"/>
            HTML,
            Image::tag()
                ->preserveAspectRatio(PreserveAspectRatio::X_MIN_Y_MIN_SLICE)
                ->render(),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <image role="banner"/>
            HTML,
            Image::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image role="banner"/>
            HTML,
            Image::tag()
                ->role(Role::BANNER)
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <image style='test-value'/>
            HTML,
            Image::tag()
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
            <image class="default-class" title="default-title"/>
            HTML,
            Image::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <image/>
            HTML,
            (string) Image::tag(),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <image transform="rotate(45)"/>
            HTML,
            Image::tag()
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
            <image class="from-theme" id="id-user"/>
            HTML,
            Image::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <image width="300"/>
            HTML,
            Image::tag()
                ->width('300')
                ->render(),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <image x="10"/>
            HTML,
            Image::tag()
                ->x(10)
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <image y="20"/>
            HTML,
            Image::tag()
                ->y(20)
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $image = Image::tag();

        self::assertNotSame(
            $image,
            $image->decoding(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->fetchpriority(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->height(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->href(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->transform(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->width(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingDecodingValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                ElementAttribute::DECODING->value,
                implode("', '", Enum::normalizeStringArray(Decoding::cases())),
            ),
        );

        Image::tag()->decoding('invalid-value');
    }

    public function testThrowInvalidArgumentExceptionForSettingFetchpriorityValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                Attribute::FETCHPRIORITY->value,
                implode("', '", Enum::normalizeStringArray(Fetchpriority::cases())),
            ),
        );

        Image::tag()->fetchpriority('invalid-value');
    }
}
