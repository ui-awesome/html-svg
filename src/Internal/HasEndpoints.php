<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `x1`, `y1`, `x2` and `y2` attributes.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/shapes.html#LineElementX1Attribute
 */
trait HasEndpoints
{
    /**
     * Sets the SVG `x1` attribute for the element.
     *
     * Creates a new instance with the specified first x-coordinate value for the rendered element.
     *
     * @param float|int|string|null $value First x coordinate value (for example, '10', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `x1` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/shapes.html#LineElementX1Attribute
     */
    public function x1(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::X1, $value);
    }

    /**
     * Sets the SVG `x2` attribute for the element.
     *
     * Creates a new instance with the specified second x-coordinate value for the rendered element.
     *
     * @param float|int|string|null $value Second x coordinate value (for example, '10', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `x2` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/shapes.html#LineElementX2Attribute
     */
    public function x2(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::X2, $value);
    }

    /**
     * Sets the SVG `y1` attribute for the element.
     *
     * Creates a new instance with the specified first y-coordinate value for the rendered element.
     *
     * @param float|int|string|null $value First y coordinate value (for example, '10', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `y1` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/shapes.html#LineElementY1Attribute
     */
    public function y1(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::Y1, $value);
    }

    /**
     * Sets the SVG `y2` attribute for the element.
     *
     * Creates a new instance with the specified second y-coordinate value for the rendered element.
     *
     * @param float|int|string|null $value Second y coordinate value (for example, '10', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `y2` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/shapes.html#LineElementY2Attribute
     */
    public function y2(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::Y2, $value);
    }
}
