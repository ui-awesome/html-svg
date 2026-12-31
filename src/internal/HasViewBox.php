<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `viewBox` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/coords.html#ViewBoxAttribute
 */
trait HasViewBox
{
    /**
     * Sets the SVG `viewBox` attribute for the element.
     *
     * @param string|null $value ViewBox value (for example, '0 0 100 100', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `viewBox` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#ViewBoxAttribute
     */
    public function viewBox(string|null $value): static
    {
        SvgSyntax::VIEW_BOX->validate($value, SvgAttribute::VIEW_BOX);

        return $this->addAttribute(SvgAttribute::VIEW_BOX, $value);
    }
}
