<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `rx` and `ry` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/geometry.html#RX
 */
trait HasRadii
{
    /**
     * Sets the SVG `rx` attribute for the element.
     *
     * @param float|int|string|null $value X-axis radius value (for example, '50', '50%', 'auto', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `rx` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#RX
     */
    public function rx(float|int|string|null $value): static
    {
        SvgSyntax::SIZE->validate($value, SvgAttribute::RX);

        return $this->addAttribute(SvgAttribute::RX, $value);
    }

    /**
     * Sets the SVG `ry` attribute for the element.
     *
     * @param float|int|string|null $value Y-axis radius value (for example, '50', '50%', 'auto', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `ry` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#RY
     */
    public function ry(float|int|string|null $value): static
    {
        SvgSyntax::SIZE->validate($value, SvgAttribute::RY);

        return $this->addAttribute(SvgAttribute::RY, $value);
    }
}
