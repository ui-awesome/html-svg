<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `pathLength` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/paths.html#PathLengthAttribute
 */
trait HasPathLength
{
    /**
     * Sets the SVG `pathLength` attribute for the element.
     *
     * @param float|int|string|null $value Path length value (for example, '100', '50.5', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not a non-negative number.
     *
     * @return static New instance with the updated `pathLength` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/paths.html#PathLengthAttribute
     */
    public function pathLength(float|int|string|null $value): static
    {
        SvgSyntax::NUMBER->validate($value, SvgAttribute::PATH_LENGTH);

        return $this->addAttribute(SvgAttribute::PATH_LENGTH, $value);
    }
}
