<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `points` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/shapes.html#PolylineElementPointsAttribute
 */
trait HasPoints
{
    /**
     * Sets the SVG `points` attribute for the element.
     *
     * Creates a new instance with the specified list of points value for the rendered element.
     *
     * @param string|null $value List of points (for example, '0,0 10,10 20,0', or `null` to unset).
     *
     * @return static New instance with the updated `points` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/shapes.html#PolylineElementPointsAttribute
     */
    public function points(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::POINTS, $value);
    }
}
