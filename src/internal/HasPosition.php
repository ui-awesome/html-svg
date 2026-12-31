<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `x` and `y` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/geometry.html#XProperty
 */
trait HasPosition
{
    /**
     * Sets the SVG `x` attribute for the element.
     *
     * @param float|int|string|null $value X coordinate value (for example, '10', '10.3', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `x` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#XProperty
     */
    public function x(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::X, $value);
    }

    /**
     * Sets the SVG `y` attribute for the element.
     *
     * @param float|int|string|null $value Y coordinate value (for example, '20', '10.3', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `y` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#YProperty
     */
    public function y(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::Y, $value);
    }
}
