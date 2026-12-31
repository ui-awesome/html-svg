<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `opacity` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/render.html#ObjectAndGroupOpacityProperties
 */
trait HasOpacity
{
    /**
     * Sets the SVG `opacity` attribute for the element.
     *
     * @param float|int|string|null $value Opacity value (for example, '0.5', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not a number or a percentage.
     *
     * @return static New instance with the updated `opacity` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/render.html#ObjectAndGroupOpacityProperties
     */
    public function opacity(float|int|string|null $value): static
    {
        SvgSyntax::OPACITY->validate($value, SvgAttribute::OPACITY);

        return $this->addAttribute(SvgAttribute::OPACITY, $value);
    }
}
