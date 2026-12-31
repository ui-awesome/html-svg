<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use InvalidArgumentException;
use Override;
use uiawesome\html\svg\internal\{BaseSvgVoid, SvgSyntax};
use uiawesome\html\svg\tag\SvgVoid;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Represents the SVG `<stop>` element for defining gradient stop positions and colors.
 *
 * Provides a concrete `<stop>` element implementation that returns {@see SvgVoid::STOP} and provides stop attribute
 * methods.
 *
 * The `<stop>` element defines a color stop for gradients such as `<linearGradient>` and `<radialGradient>`.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/stop
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Stop extends BaseSvgVoid
{
    /**
     * Sets the SVG `offset` attribute for the element.
     *
     * @param float|int|string|null $value Offset value (for example, '0.25', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not a number or a percentage.
     *
     * @return static New instance with the updated `offset` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#StopElementOffsetAttribute
     */
    public function offset(float|int|string|null $value): static
    {
        SvgSyntax::OFFSET->validate($value, SvgAttribute::OFFSET);

        return $this->addAttribute(SvgAttribute::OFFSET, $value);
    }

    /**
     * Sets the SVG `stop-color` attribute for the element.
     *
     * @param string|null $value Stop color value (for example, '#ff0000', 'currentColor', or `null` to unset).
     *
     * @return static New instance with the updated `stop-color` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#StopColorProperty
     */
    public function stopColor(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::STOP_COLOR, $value);
    }

    /**
     * Sets the SVG `stop-opacity` attribute for the element.
     *
     * @param float|int|string|null $value Stop opacity value (for example, '0.5', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not a number or a percentage.
     *
     * @return static New instance with the updated `stop-opacity` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#StopOpacityProperty
     */
    public function stopOpacity(float|int|string|null $value): static
    {
        SvgSyntax::OPACITY->validate($value, SvgAttribute::STOP_OPACITY);

        return $this->addAttribute(SvgAttribute::STOP_OPACITY, $value);
    }

    /**
     * Returns the tag enumeration for the `<stop>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<stop>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::STOP;
    }
}
