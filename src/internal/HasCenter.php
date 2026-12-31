<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `cx` and `cy` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/geometry.html#CxProperty
 */
trait HasCenter
{
    /**
     * Sets the SVG `cx` attribute for the element.
     *
     * @param float|int|string|null $value Center x-coordinate value (for example, '50', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `cx` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#CxProperty
     */
    public function cx(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::CX, $value);
    }

    /**
     * Sets the SVG `cy` attribute for the element.
     *
     * @param float|int|string|null $value Center y-coordinate value (for example, '50', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `cy` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#CyProperty
     */
    public function cy(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::CY, $value);
    }
}
