<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `r` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/geometry.html#R
 */
trait HasRadius
{
    /**
     * Sets the SVG `r` attribute for the element.
     *
     * Creates a new instance with the specified radius value for the rendered element.
     *
     * @param float|int|string|null $value Radius value (for example, '25', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `r` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#R
     */
    public function r(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::R, $value);
    }
}
