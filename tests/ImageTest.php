<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Tests;

use InvalidArgumentException;
use PHPForge\Support\LineEndingNormalizer;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use UIAwesome\Html\Attribute\Values\{Aria, Data, Decoding, Fetchpriority, Language, Role};
use UIAwesome\Html\Core\Config\{Call, ComponentContext, Config, Cookbook, Recipe};
use UIAwesome\Html\Helper\Enum;
use UIAwesome\Html\Helper\Exception\Message as HelperMessage;
use UIAwesome\Html\Svg\Exception\Message;
use UIAwesome\Html\Svg\Image;
use UIAwesome\Html\Svg\Tests\Support\Stub\Theme;
use UIAwesome\Html\Svg\Values\{PreserveAspectRatio, SvgAttribute};

/**
 * Unit tests for {@see Image} element rendering and attribute handling.
 *
 * Verifies rendered output, configuration precedence, immutability, and validation behavior for {@see Image::tag()}.
 *
 * {@see Image} for element implementation details.
 * {@see Config} for application-scoped configuration.
 */
#[Group('svg')]
final class ImageTest extends TestCase
{
    public function testRenderWithAccesskey(): void
    {
        self::assertEquals(
            <<<HTML
            <image accesskey="k"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->accesskey('k')->render(),
            ),
            "Failed asserting that element renders correctly with 'accesskey' attribute.",
        );
    }

    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <image aria-pressed="true"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->addAriaAttribute('pressed', true)->render(),
            ),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddAriaAttributeUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image aria-pressed="true"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->addAriaAttribute(Aria::PRESSED, true)->render(),
            ),
            "Failed asserting that element renders correctly with 'addAriaAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <image data-value="value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->addDataAttribute('value', 'value')->render(),
            ),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAddDataAttributeUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image data-value="value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->addDataAttribute(Data::VALUE, 'value')->render(),
            ),
            "Failed asserting that element renders correctly with 'addDataAttribute()' method.",
        );
    }

    public function testRenderWithAriaAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <image aria-controls="modal-1" aria-hidden="false" aria-label="Close"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()
                    ->ariaAttributes(
                        [
                            'controls' => static fn(): string => 'modal-1',
                            'hidden' => false,
                            'label' => 'Close',
                        ],
                    )
                    ->render(),
            ),
            "Failed asserting that element renders correctly with 'ariaAttributes()' method.",
        );
    }

    public function testRenderWithAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <image class="value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->attributes(['class' => 'value'])->render(),
            ),
            "Failed asserting that element renders correctly with 'attributes()' method.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertEquals(
            <<<HTML
            <image class="value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->class('value')->render(),
            ),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <image data-value="test-value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->dataAttributes(['value' => 'test-value'])->render(),
            ),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithDecoding(): void
    {
        self::assertEquals(
            <<<HTML
            <image decoding="async"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->decoding('async')->render(),
            ),
            "Failed asserting that element renders correctly with 'decoding' attribute.",
        );
    }

    public function testRenderWithDecodingUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image decoding="sync"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->decoding(Decoding::SYNC)->render(),
            ),
            "Failed asserting that element renders correctly with 'decoding' attribute.",
        );
    }

    public function testRenderWithDefaultConfigurationValues(): void
    {
        self::assertEquals(
            <<<HTML
            <image class="default-class"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag(['class' => 'default-class'])->render(),
            ),
            'Failed asserting that default configuration values are applied correctly.',
        );
    }

    public function testRenderWithDefaultsFromConfig(): void
    {
        $config = new Config(
            new Theme(
                'svg',
                new Recipe(
                    'svg.image',
                    new Cookbook(new Call('class', 'default-class'), new Call('title', 'default-title')),
                ),
            ),
        );

        self::assertEquals(
            <<<HTML
            <image class="default-class" title="default-title"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()
                    ->config($config, new ComponentContext('image'))
                    ->render(),
            ),
            'Failed asserting that config recipes are applied correctly.',
        );
    }

    public function testRenderWithDir(): void
    {
        self::assertEquals(
            <<<HTML
            <image dir="rtl"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->dir('rtl')->render(),
            ),
            "Failed asserting that element renders correctly with 'dir' attribute.",
        );
    }

    public function testRenderWithFetchpriority(): void
    {
        self::assertEquals(
            <<<HTML
            <image fetchpriority="high"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->fetchpriority('high')->render(),
            ),
            "Failed asserting that element renders correctly with 'fetchpriority' attribute.",
        );
    }

    public function testRenderWithFetchpriorityUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image fetchpriority="low"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->fetchpriority(Fetchpriority::LOW)->render(),
            ),
            "Failed asserting that element renders correctly with 'fetchpriority' attribute.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertEquals(
            <<<HTML
            <image height="200"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->height('200')->render(),
            ),
            "Failed asserting that element renders correctly with 'height' attribute.",
        );
    }

    public function testRenderWithHidden(): void
    {
        self::assertEquals(
            <<<HTML
            <image hidden="hidden"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->hidden(true)->render(),
            ),
            "Failed asserting that element renders correctly with 'hidden' attribute.",
        );
    }

    public function testRenderWithHref(): void
    {
        self::assertEquals(
            <<<HTML
            <image href="image.png"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->href('image.png')->render(),
            ),
            "Failed asserting that element renders correctly with 'href' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertEquals(
            <<<HTML
            <image id="test-id"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->id('test-id')->render(),
            ),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLangUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image lang="es"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->lang(Language::SPANISH)->render(),
            ),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <image opacity="0.5"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->opacity('0.5')->render(),
            ),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatio(): void
    {
        self::assertEquals(
            <<<HTML
            <image preserveAspectRatio="xMidYMid meet"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->preserveAspectRatio('xMidYMid meet')->render(),
            ),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithPreserveAspectRatioUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image preserveAspectRatio="xMinYMin slice"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->preserveAspectRatio(PreserveAspectRatio::X_MIN_Y_MIN_SLICE)->render(),
            ),
            "Failed asserting that element renders correctly with 'preserveAspectRatio' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertEquals(
            <<<HTML
            <image role="banner"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->role('banner')->render(),
            ),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRoleUsingEnum(): void
    {
        self::assertEquals(
            <<<HTML
            <image role="banner"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->role(Role::BANNER)->render(),
            ),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertEquals(
            <<<HTML
            <image style='test-value'/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->style('test-value')->render(),
            ),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTitle(): void
    {
        self::assertEquals(
            <<<HTML
            <image title="test-value"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->title('test-value')->render(),
            ),
            "Failed asserting that element renders correctly with 'title' attribute.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertEquals(
            <<<HTML
            <image/>
            HTML,
            LineEndingNormalizer::normalize(
                (string) Image::tag(),
            ),
            "Failed asserting that '__toString()' method renders correctly.",
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertEquals(
            <<<HTML
            <image transform="rotate(45)"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->transform('rotate(45)')->render(),
            ),
            "Failed asserting that element renders correctly with 'transform' attribute.",
        );
    }

    public function testRenderWithTranslate(): void
    {
        self::assertEquals(
            <<<HTML
            <image translate="no"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->translate(false)->render(),
            ),
            "Failed asserting that element renders correctly with 'translate' attribute.",
        );
    }

    public function testRenderWithUserOverridesConfigDefaults(): void
    {
        $config = new Config(
            new Theme(
                'svg',
                new Recipe(
                    'svg.image',
                    new Cookbook(new Call('class', 'from-global'), new Call('id', 'id-global')),
                ),
            ),
        );

        self::assertEquals(
            <<<HTML
            <image class="from-global" id="id-user"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()
                    ->config($config, new ComponentContext('image'))
                    ->id('id-user')
                    ->render(),
            ),
            'Failed asserting that local calls override config defaults correctly.',
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertEquals(
            <<<HTML
            <image width="300"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->width('300')->render(),
            ),
            "Failed asserting that element renders correctly with 'width' attribute.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertEquals(
            <<<HTML
            <image x="10"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->x(10)->render(),
            ),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertEquals(
            <<<HTML
            <image y="20"/>
            HTML,
            LineEndingNormalizer::normalize(
                Image::tag()->y(20)->render(),
            ),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $image = Image::tag();

        self::assertNotSame(
            $image,
            $image->decoding(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->fetchpriority(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->height(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->href(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->opacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->transform(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->width(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->x(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $image,
            $image->y(''),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForSettingDecodingValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            HelperMessage::VALUE_NOT_IN_LIST->getMessage(
                'invalid-value',
                SvgAttribute::DECODING->value,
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
                SvgAttribute::FETCHPRIORITY->value,
                implode("', '", Enum::normalizeStringArray(Fetchpriority::cases())),
            ),
        );

        Image::tag()->fetchpriority('invalid-value');
    }

    public function testThrowInvalidArgumentExceptionForSettingOpacityValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_OUT_OF_RANGE_OR_NULL->getMessage(0, 1),
        );

        Image::tag()->opacity('invalid-value');
    }
}
