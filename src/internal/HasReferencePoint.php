<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `refX` and `refY` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementRefXAttribute
 */
trait HasReferencePoint
{
    /**
     * Sets the SVG `refX` attribute for the marker element.
     *
     * @param float|int|string|null $value Reference x coordinate value (for example, '0', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `refX` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementRefXAttribute
     */
    public function refX(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::REF_X, $value);
    }

    /**
     * Sets the SVG `refY` attribute for the marker element.
     *
     * @param float|int|string|null $value Reference y coordinate value (for example, '0', '50%', or `null` to unset).
     *
     * @return static New instance with the updated `refY` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementRefYAttribute
     */
    public function refY(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::REF_Y, $value);
    }
}
