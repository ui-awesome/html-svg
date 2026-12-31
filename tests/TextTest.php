<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\html\svg\Text;
use uiawesome\html\svg\values\{
    DominantBaseline,
    FontStyle,
    LengthAdjust,
    SvgAttribute,
    TextAnchor,
    TextDecorationLine,
    TextDecorationStyle,
    WritingMode
};
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Text} element rendering, content, and attribute handling.
 *
 * Verifies rendered output, theme precedence, immutability, and validation behavior for {@see Text::tag()}.
 *
 * {@see Text} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class TextTest extends TestCase
{
    public function testRenderWithAddAriaAttribute(): void
    {
        self::assertEquals(
            <<<HTML
            <text aria-pressed="true">
            value
            </text>
            HTML,
            Text::tag()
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
            <text data-value="value">
            value
            </text>
            HTML,
            Text::tag()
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
            <text aria-controls="modal-1" aria-hidden="false" aria-label="Close">
            value
            </text>
            HTML,
            Text::tag()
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
            <text class="value">
            value
            </text>
            HTML,
            Text::tag()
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
            <text>
            Content
            </text>
            HTML,
            Text::tag()->begin() . 'Content' . Text::end(),
            "Failed asserting that element renders correctly with 'begin()' and 'end()' methods.",
        );
    }

    public function testRenderWithClass(): void
    {
        self::assertSame(
            <<<HTML
            <text class="text-class">
            </text>
            HTML,
            Text::tag()
                ->class('text-class')
                ->render(),
            "Failed asserting that element renders correctly with 'class' attribute.",
        );
    }

    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <text>
            Hello SVG
            </text>
            HTML,
            Text::tag()
                ->content('Hello SVG')
                ->render(),
            'Failed asserting that element renders correctly with content.',
        );
    }

    public function testRenderWithDataAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <text data-value="test-value">
            value
            </text>
            HTML,
            Text::tag()
                ->content('value')
                ->dataAttributes(['value' => 'test-value'])
                ->render(),
            "Failed asserting that element renders correctly with 'dataAttributes()' method.",
        );
    }

    public function testRenderWithDominantBaseline(): void
    {
        self::assertSame(
            <<<HTML
            <text dominant-baseline="middle">
            </text>
            HTML,
            Text::tag()
                ->dominantBaseline('middle')
                ->render(),
            "Failed asserting that element renders correctly with 'dominant-baseline' attribute.",
        );
    }

    public function testRenderWithDominantBaselineUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text dominant-baseline="hanging">
            </text>
            HTML,
            Text::tag()
                ->dominantBaseline(DominantBaseline::HANGING)
                ->render(),
            "Failed asserting that element renders correctly with 'dominant-baseline' attribute using enum.",
        );
    }

    public function testRenderWithDx(): void
    {
        self::assertSame(
            <<<HTML
            <text dx="5">
            </text>
            HTML,
            Text::tag()
                ->dx('5')
                ->render(),
            "Failed asserting that element renders correctly with 'dx' attribute.",
        );
    }

    public function testRenderWithDy(): void
    {
        self::assertSame(
            <<<HTML
            <text dy="10">
            </text>
            HTML,
            Text::tag()
                ->dy('10')
                ->render(),
            "Failed asserting that element renders correctly with 'dy' attribute.",
        );
    }

    public function testRenderWithFill(): void
    {
        self::assertSame(
            <<<HTML
            <text fill="blue">
            </text>
            HTML,
            Text::tag()
                ->fill('blue')
                ->render(),
            "Failed asserting that element renders correctly with 'fill' attribute.",
        );
    }

    public function testRenderWithFontFamily(): void
    {
        self::assertSame(
            <<<HTML
            <text font-family="Arial">
            </text>
            HTML,
            Text::tag()
                ->fontFamily('Arial')
                ->render(),
            "Failed asserting that element renders correctly with 'font-family' attribute.",
        );
    }

    public function testRenderWithFontSize(): void
    {
        self::assertSame(
            <<<HTML
            <text font-size="16">
            </text>
            HTML,
            Text::tag()
                ->fontSize('16')
                ->render(),
            "Failed asserting that element renders correctly with 'font-size' attribute.",
        );
    }

    public function testRenderWithFontStyle(): void
    {
        self::assertSame(
            <<<HTML
            <text font-style="italic">
            </text>
            HTML,
            Text::tag()
                ->fontStyle('italic')
                ->render(),
            "Failed asserting that element renders correctly with 'font-style' attribute.",
        );
    }

    public function testRenderWithFontStyleUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text font-style="oblique">
            </text>
            HTML,
            Text::tag()
                ->fontStyle(FontStyle::OBLIQUE)
                ->render(),
            "Failed asserting that element renders correctly with 'font-style' attribute using enum.",
        );
    }

    public function testRenderWithFontWeight(): void
    {
        self::assertSame(
            <<<HTML
            <text font-weight="bold">
            </text>
            HTML,
            Text::tag()
                ->fontWeight('bold')
                ->render(),
            "Failed asserting that element renders correctly with 'font-weight' attribute.",
        );
    }

    public function testRenderWithId(): void
    {
        self::assertSame(
            <<<HTML
            <text id="text-id">
            </text>
            HTML,
            Text::tag()
                ->id('text-id')
                ->render(),
            "Failed asserting that element renders correctly with 'id' attribute.",
        );
    }

    public function testRenderWithLang(): void
    {
        self::assertEquals(
            <<<HTML
            <text lang="es">
            value
            </text>
            HTML,
            Text::tag()
                ->content('value')
                ->lang('es')
                ->render(),
            "Failed asserting that element renders correctly with 'lang' attribute.",
        );
    }

    public function testRenderWithLengthAdjust(): void
    {
        self::assertSame(
            <<<HTML
            <text lengthAdjust="spacing">
            </text>
            HTML,
            Text::tag()
                ->lengthAdjust('spacing')
                ->render(),
            "Failed asserting that element renders correctly with 'lengthAdjust' attribute.",
        );
    }

    public function testRenderWithLengthAdjustUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text lengthAdjust="spacingAndGlyphs">
            </text>
            HTML,
            Text::tag()
                ->lengthAdjust(LengthAdjust::SPACING_AND_GLYPHS)
                ->render(),
            "Failed asserting that element renders correctly with 'lengthAdjust' attribute using enum.",
        );
    }

    public function testRenderWithLetterSpacing(): void
    {
        self::assertSame(
            <<<HTML
            <text letter-spacing="2">
            </text>
            HTML,
            Text::tag()
                ->letterSpacing('2')
                ->render(),
            "Failed asserting that element renders correctly with 'letter-spacing' attribute.",
        );
    }

    public function testRenderWithOpacity(): void
    {
        self::assertSame(
            <<<HTML
            <text opacity="0.5">
            </text>
            HTML,
            Text::tag()
                ->opacity('0.5')
                ->render(),
            "Failed asserting that element renders correctly with 'opacity' attribute.",
        );
    }

    public function testRenderWithRole(): void
    {
        self::assertSame(
            <<<HTML
            <text role="banner">
            </text>
            HTML,
            Text::tag()
                ->role('banner')
                ->render(),
            "Failed asserting that element renders correctly with 'role' attribute.",
        );
    }

    public function testRenderWithRotate(): void
    {
        self::assertSame(
            <<<HTML
            <text rotate="45">
            </text>
            HTML,
            Text::tag()
                ->rotate('45')
                ->render(),
            "Failed asserting that element renders correctly with 'rotate' attribute.",
        );
    }

    public function testRenderWithStroke(): void
    {
        self::assertSame(
            <<<HTML
            <text stroke="red">
            </text>
            HTML,
            Text::tag()
                ->stroke('red')
                ->render(),
            "Failed asserting that element renders correctly with 'stroke' attribute.",
        );
    }

    public function testRenderWithStrokeDashArray(): void
    {
        self::assertSame(
            <<<HTML
            <text stroke-dasharray="5.3">
            </text>
            HTML,
            Text::tag()
                ->strokeDashArray(5.3)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-dasharray' attribute.",
        );
    }

    public function testRenderWithStrokeWidth(): void
    {
        self::assertSame(
            <<<HTML
            <text stroke-width="2">
            </text>
            HTML,
            Text::tag()
                ->strokeWidth(2)
                ->render(),
            "Failed asserting that element renders correctly with 'stroke-width' attribute.",
        );
    }

    public function testRenderWithStyle(): void
    {
        self::assertSame(
            <<<HTML
            <text style='color: red;'>
            </text>
            HTML,
            Text::tag()
                ->style('color: red;')
                ->render(),
            "Failed asserting that element renders correctly with 'style' attribute.",
        );
    }

    public function testRenderWithTabIndex(): void
    {
        self::assertEquals(
            <<<HTML
            <text tabindex="3">
            value
            </text>
            HTML,
            Text::tag()
                ->content('value')
                ->tabIndex(3)
                ->render(),
            "Failed asserting that element renders correctly with 'tabindex' attribute.",
        );
    }

    public function testRenderWithTextAnchor(): void
    {
        self::assertSame(
            <<<HTML
            <text text-anchor="middle">
            </text>
            HTML,
            Text::tag()
                ->textAnchor('middle')
                ->render(),
            "Failed asserting that element renders correctly with 'text-anchor' attribute.",
        );
    }

    public function testRenderWithTextAnchorUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text text-anchor="end">
            </text>
            HTML,
            Text::tag()
                ->textAnchor(TextAnchor::END)
                ->render(),
            "Failed asserting that element renders correctly with 'text-anchor' attribute using enum.",
        );
    }

    public function testRenderWithTextDecoration(): void
    {
        self::assertSame(
            <<<HTML
            <text text-decoration="underline">
            </text>
            HTML,
            Text::tag()
                ->textDecoration('underline')
                ->render(),
            "Failed asserting that element renders correctly with 'text-decoration' attribute.",
        );
    }

    public function testRenderWithTextDecorationUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text text-decoration="line-through">
            </text>
            HTML,
            Text::tag()
                ->textDecoration(TextDecorationLine::LINE_THROUGH)
                ->render(),
            "Failed asserting that element renders correctly with 'text-decoration' attribute using enum.",
        );
        self::assertSame(
            <<<HTML
            <text text-decoration="dashed">
            </text>
            HTML,
            Text::tag()
                ->textDecoration(TextDecorationStyle::DASHED)
                ->render(),
            "Failed asserting that element renders correctly with 'text-decoration' attribute using enum.",
        );
    }

    public function testRenderWithTextLength(): void
    {
        self::assertSame(
            <<<HTML
            <text textLength="200">
            </text>
            HTML,
            Text::tag()
                ->textLength('200')
                ->render(),
            "Failed asserting that element renders correctly with 'textLength' attribute.",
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
            <text class="default-class" title="default-title">
            value
            </text>
            HTML,
            Text::tag()
                ->theme($theme, Part::ELEMENT)
                ->content('value')
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testRenderWithTransform(): void
    {
        self::assertSame(
            <<<HTML
            <text transform="rotate(45)">
            </text>
            HTML,
            Text::tag()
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
            <text class="from-theme" id="id-user">
            </text>
            HTML,
            Text::tag()
                ->theme($theme, Part::ELEMENT)
                ->id('id-user')
                ->render(),
            'Failed asserting that local calls override theme answers correctly.',
        );
    }

    public function testRenderWithWordSpacing(): void
    {
        self::assertSame(
            <<<HTML
            <text word-spacing="5">
            </text>
            HTML,
            Text::tag()
                ->wordSpacing('5')
                ->render(),
            "Failed asserting that element renders correctly with 'word-spacing' attribute.",
        );
    }

    public function testRenderWithWritingMode(): void
    {
        self::assertSame(
            <<<HTML
            <text writing-mode="vertical-rl">
            </text>
            HTML,
            Text::tag()
                ->writingMode('vertical-rl')
                ->render(),
            "Failed asserting that element renders correctly with 'writing-mode' attribute.",
        );
    }

    public function testRenderWithWritingModeUsingEnum(): void
    {
        self::assertSame(
            <<<HTML
            <text writing-mode="horizontal-tb">
            </text>
            HTML,
            Text::tag()
                ->writingMode(WritingMode::HORIZONTAL_TB)
                ->render(),
            "Failed asserting that element renders correctly with 'writing-mode' attribute using enum.",
        );
    }

    public function testRenderWithX(): void
    {
        self::assertSame(
            <<<HTML
            <text x="100">
            </text>
            HTML,
            Text::tag()
                ->x('100')
                ->render(),
            "Failed asserting that element renders correctly with 'x' attribute.",
        );
    }

    public function testRenderWithY(): void
    {
        self::assertSame(
            <<<HTML
            <text y="50">
            </text>
            HTML,
            Text::tag()
                ->y('50')
                ->render(),
            "Failed asserting that element renders correctly with 'y' attribute.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $text = Text::tag();

        self::assertNotSame(
            $text,
            $text->dominantBaseline(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->dx(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->dy(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->fontFamily(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->fontSize(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->fontStyle(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->fontWeight(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->lengthAdjust(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->letterSpacing(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->rotate(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->textAnchor(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->textDecoration(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->textLength(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->wordSpacing(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->writingMode(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->x(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $text,
            $text->y(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }

    public function testThrowInvalidArgumentExceptionForDominantBaseline(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid',
                SvgAttribute::DOMINANT_BASELINE->value,
                implode("', '", Enum::normalizeStringArray(DominantBaseline::cases())),
            ),
        );

        Text::tag()
            ->dominantBaseline('invalid')
            ->render();
    }

    public function testThrowInvalidArgumentExceptionForLengthAdjust(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid',
                SvgAttribute::LENGTH_ADJUST->value,
                implode("', '", Enum::normalizeStringArray(LengthAdjust::cases())),
            ),
        );

        Text::tag()
            ->lengthAdjust('invalid')
            ->render();
    }

    public function testThrowInvalidArgumentExceptionForTextAnchor(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid',
                SvgAttribute::TEXT_ANCHOR->value,
                implode("', '", Enum::normalizeStringArray(TextAnchor::cases())),
            ),
        );

        Text::tag()
            ->textAnchor('invalid')
            ->render();
    }

    public function testThrowInvalidArgumentExceptionForWritingMode(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage(
                'invalid',
                SvgAttribute::WRITING_MODE->value,
                implode("', '", Enum::normalizeStringArray(WritingMode::cases())),
            ),
        );

        Text::tag()
            ->writingMode('invalid')
            ->render();
    }
}
