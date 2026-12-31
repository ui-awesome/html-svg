<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `r` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/geometry.html#R
 */
trait HasRadius
{
    /**
     * Sets the SVG `r` attribute for the element.
     *
     * @param float|int|string|null $value Radius value (for example, '25', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `r` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#R
     */
    public function r(float|int|string|null $value): static
    {
        SvgSyntax::LENGTH->validate($value, SvgAttribute::R);

        return $this->addAttribute(SvgAttribute::R, $value);
    }
}
