<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use InvalidArgumentException;
use Stringable;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Svg\Internal\{HasFill, HasOpacity, HasPosition, HasStroke, HasTransform};
use UIAwesome\Html\Svg\Tag\SvgBlock;
use UIAwesome\Html\Svg\Values\{
    DominantBaseline,
    FontStyle,
    LengthAdjust,
    SvgAttribute,
    TextAnchor,
    TextDecorationLine,
    TextDecorationStyle,
    WritingMode,
};
use UnitEnum;

/**
 * Represents the SVG `<text>` (text) element for rendering text content in SVG graphics.
 *
 * Provides a concrete `<text>` element implementation that returns {@see SvgBlock::TEXT} and provides text layout,
 * typography, paint, and transform attribute methods.
 *
 * The `<text>` element defines text content with positioning, layout, and typography attributes.
 *
 * Usage example:
 * ```php
 * use UIAwesome\Html\Svg\Text;
 *
 * echo Text::tag()
 *     ->x(12)
 *     ->y(24)
 *     ->fontSize(16)
 *     ->fill('currentColor')
 *     ->content('Hello SVG')
 *     ->render();
 * ```
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/text
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Text extends BaseBlock
{
    use HasFill;
    use HasOpacity;
    use HasPosition;
    use HasStroke;
    use HasTransform;

    /**
     * Sets SVG `dominant-baseline` attribute for the element.
     *
     * Creates a new instance with the specified dominant baseline value for the rendered element.
     *
     * @param DominantBaseline|string|null $value Dominant baseline value to set for the element. Accepts 'auto',
     * 'alphabetic', 'middle', 'central', 'hanging', 'mathematical', 'ideographic', 'text-top', 'text-bottom',
     * {@see DominantBaseline} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see DominantBaseline} enum or string.
     *
     * @return static New instance with the updated `dominant-baseline` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#DominantBaselineProperty
     * {@see DominantBaseline} for predefined enum values.
     */
    public function dominantBaseline(DominantBaseline|string|null $value): static
    {
        Validator::oneOf($value, DominantBaseline::cases(), SvgAttribute::DOMINANT_BASELINE);

        return $this->addAttribute(SvgAttribute::DOMINANT_BASELINE, $value);
    }

    /**
     * Sets the SVG `dx` attribute for the element.
     *
     * Creates a new instance with the specified dx-offset value for the rendered element.
     *
     * @param float|int|string|null $value DX offset value (for example, '10', '5 10 15', or `null` to unset).
     *
     * @return static New instance with the updated `dx` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextElementDXAttribute
     */
    public function dx(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::DX, $value);
    }

    /**
     * Sets the SVG `dy` attribute for the element.
     *
     * Creates a new instance with the specified dy-offset value for the rendered element.
     *
     * @param float|int|string|null $value DY offset value (for example, '10', '5 10 15', or `null` to unset).
     *
     * @return static New instance with the updated `dy` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextElementDYAttribute
     */
    public function dy(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::DY, $value);
    }

    /**
     * Sets the SVG `font-family` attribute for the element.
     *
     * Creates a new instance with the specified font family value for the rendered element.
     *
     * @param string|null $value Font family value (for example, 'Arial', 'Arial, sans-serif', or `null` to unset).
     *
     * @return static New instance with the updated `font-family` attribute.
     *
     * @see https://www.w3.org/TR/css-fonts-3/#font-family-prop
     */
    public function fontFamily(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FONT_FAMILY, $value);
    }

    /**
     * Sets the SVG `font-size` attribute for the element.
     *
     * Creates a new instance with the specified font size value for the rendered element.
     *
     * @param float|int|string|null $value Font size value (for example, '16', '1.2em', '120%', or `null` to unset).
     *
     * @return static New instance with the updated `font-size` attribute.
     *
     * @see https://www.w3.org/TR/css-fonts-3/#font-size-prop
     */
    public function fontSize(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FONT_SIZE, $value);
    }

    /**
     * Sets SVG `font-style` attribute for the element.
     *
     * Creates a new instance with the specified font style value for the rendered element.
     *
     * @param FontStyle|string|null $value Font style value to set for the element. Accepts 'normal', 'italic',
     * 'oblique', {@see FontStyle} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see FontStyle} enum or string.
     *
     * @return static New instance with the updated `font-style` attribute.
     *
     * @see https://www.w3.org/TR/css-fonts-3/#font-style-prop
     * {@see FontStyle} for predefined enum values.
     */
    public function fontStyle(FontStyle|string|null $value): static
    {
        Validator::oneOf($value, FontStyle::cases(), SvgAttribute::FONT_STYLE);

        return $this->addAttribute(SvgAttribute::FONT_STYLE, $value);
    }

    /**
     * Sets the SVG `font-weight` attribute for the element.
     *
     * Creates a new instance with the specified font weight value for the rendered element.
     *
     * @param int|string|null $value Font weight value (for example, '700', 'bold', or `null` to unset).
     *
     * @return static New instance with the updated `font-weight` attribute.
     *
     * @see https://www.w3.org/TR/css-fonts-3/#font-weight-prop
     */
    public function fontWeight(int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FONT_WEIGHT, $value);
    }

    /**
     * Sets SVG `lengthAdjust` attribute for the element.
     *
     * Creates a new instance with the specified length adjust value for the rendered element.
     *
     * @param LengthAdjust|string|null $value Length adjust value (for example, 'spacing', {@see LengthAdjust} enum,
     * or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see LengthAdjust} enum or string.
     *
     * @return static New instance with the updated `lengthAdjust` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextElementLengthAdjustAttribute
     * {@see LengthAdjust} for predefined enum values.
     */
    public function lengthAdjust(LengthAdjust|string|null $value): static
    {
        Validator::oneOf($value, LengthAdjust::cases(), SvgAttribute::LENGTH_ADJUST);

        return $this->addAttribute(SvgAttribute::LENGTH_ADJUST, $value);
    }

    /**
     * Sets the SVG `letter-spacing` attribute for the element.
     *
     * Creates a new instance with the specified letter spacing value for the rendered element.
     *
     * @param float|int|string|null $value Letter spacing value (for example, '2', '0.1em', 'normal', or `null` to
     * unset).
     *
     * @return static New instance with the updated `letter-spacing` attribute.
     *
     * @see https://www.w3.org/TR/css-text-3/#letter-spacing-property
     */
    public function letterSpacing(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::LETTER_SPACING, $value);
    }

    /**
     * Sets the SVG `rotate` attribute for the element.
     *
     * Creates a new instance with the specified rotation value for the rendered element.
     *
     * @param float|int|string|null $value Rotate value (for example, '45', '10 20 30 40', or `null` to unset).
     *
     * @return static New instance with the updated `rotate` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextElementRotateAttribute
     */
    public function rotate(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::ROTATE, $value);
    }

    /**
     * Sets SVG `text-anchor` attribute for the element.
     *
     * Creates a new instance with the specified text anchor value for the rendered element.
     *
     * @param string|TextAnchor|null $value Text anchor value to set for the element. Accepts 'start', 'middle', 'end',
     * {@see TextAnchor} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see TextAnchor} enum or string.
     *
     * @return static New instance with the updated `text-anchor` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextAnchorProperty
     * {@see TextAnchor} for predefined enum values.
     */
    public function textAnchor(string|TextAnchor|null $value): static
    {
        Validator::oneOf($value, TextAnchor::cases(), SvgAttribute::TEXT_ANCHOR);

        return $this->addAttribute(SvgAttribute::TEXT_ANCHOR, $value);
    }

    /**
     * Sets the SVG `text-decoration` shorthand attribute for the text element.
     *
     * Creates a new instance with the specified text decoration value for the rendered element.
     *
     * @param string|TextDecorationLine|TextDecorationStyle|null $value Text decoration shorthand value (for example,
     * 'underline wavy red', {@see TextDecorationLine} enum, or `null` to unset).
     *
     * @return static New instance with the updated `text-decoration` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextDecorationProperties
     * {@see TextDecorationLine} for predefined line enum values.
     * {@see TextDecorationStyle} for predefined style enum values.
     */
    public function textDecoration(string|TextDecorationLine|TextDecorationStyle|null $value): static
    {
        return $this->addAttribute(SvgAttribute::TEXT_DECORATION, $value);
    }

    /**
     * Sets the SVG `textLength` attribute for the element.
     *
     * Creates a new instance with the specified text length value for the rendered element.
     *
     * @param float|int|string|null $value Text length value (for example, '100', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `textLength` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#TextElementTextLengthAttribute
     */
    public function textLength(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::TEXT_LENGTH, $value);
    }

    /**
     * Sets the `title` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Advisory title text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `title` attribute.
     */
    public function title(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(SvgAttribute::TITLE, $value);
    }

    /**
     * Sets the SVG `word-spacing` attribute for the element.
     *
     * Creates a new instance with the specified word spacing value for the rendered element.
     *
     * @param float|int|string|null $value Word spacing value (for example, '5', '0.5em', 'normal', or `null` to
     * unset).
     *
     * @return static New instance with the updated `word-spacing` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#WordSpacingProperty
     */
    public function wordSpacing(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::WORD_SPACING, $value);
    }

    /**
     * Sets SVG `writing-mode` attribute for the element.
     *
     * Creates a new instance with the specified writing mode value for the rendered element.
     *
     * @param string|WritingMode|null $value Writing mode value to set for the element. Accepts 'horizontal-tb',
     * 'vertical-rl', 'vertical-lr', 'sideways-rl', 'sideways-lr', {@see WritingMode} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see WritingMode} enum or string.
     *
     * @return static New instance with the updated `writing-mode` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/text.html#WritingModeProperty
     * {@see WritingMode} for predefined enum values.
     */
    public function writingMode(string|WritingMode|null $value): static
    {
        Validator::oneOf($value, WritingMode::cases(), SvgAttribute::WRITING_MODE);

        return $this->addAttribute(SvgAttribute::WRITING_MODE, $value);
    }

    /**
     * Returns the tag enumeration for the `<text>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<text>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::TEXT;
    }
}
