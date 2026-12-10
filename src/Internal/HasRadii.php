<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `rx` and `ry` attributes.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/geometry.html#RX
 */
trait HasRadii
{
    /**
     * Sets the SVG `rx` attribute for the element.
     *
     * Creates a new instance with the specified x-axis radius value for the rendered element.
     *
     * @param float|int|string|null $value X-axis radius value (for example, '50', '10px', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `rx` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#RX
     */
    public function rx(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::RX, $value);
    }

    /**
     * Sets the SVG `ry` attribute for the element.
     *
     * Creates a new instance with the specified y-axis radius value for the rendered element.
     *
     * @param float|int|string|null $value Y-axis radius value (for example, '50', '10px', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `ry` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#RY
     */
    public function ry(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::RY, $value);
    }
}
