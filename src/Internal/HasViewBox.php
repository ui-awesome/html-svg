<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `viewBox` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/coords.html#ViewBoxAttribute
 */
trait HasViewBox
{
    /**
     * Sets the SVG `viewBox` attribute for the element.
     *
     * Creates a new instance with the specified view box value for the rendered element.
     *
     * @param string|null $value ViewBox value (for example, '0 0 100 100', or `null` to unset).
     *
     * @return static New instance with the updated `viewBox` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#ViewBoxAttribute
     */
    public function viewBox(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::VIEW_BOX, $value);
    }
}
