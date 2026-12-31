<?php

declare(strict_types=1);

namespace uiawesome\html\svg\values;

/**
 * Represents literal string values for the SVG `fill-rule` attribute.
 *
 * Provides the keyword values used by the `fill-rule` attribute.
 *
 * @see \uiawesome\html\svg\Circle::fillRule()
 * @see \uiawesome\html\svg\Ellipse::fillRule()
 * @see \uiawesome\html\svg\G::fillRule()
 * @see \uiawesome\html\svg\Line::fillRule()
 * @see \uiawesome\html\svg\Path::fillRule()
 * @see \uiawesome\html\svg\Polygon::fillRule()
 * @see \uiawesome\html\svg\Polyline::fillRule()
 * @see \uiawesome\html\svg\Rect::fillRule()
 * @see \uiawesome\html\svg\Text::fillRule()
 */
enum FillRule: string
{
    /**
     * `evenodd` - This value determines the "insideness" of a point on the canvas by drawing a ray from that point to
     * infinity in any direction and counting the number of path segments from the given shape that the ray crosses.
     *
     * If this number is odd, the point is inside; if even, the point is outside.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#FillRuleProperty
     */
    case EVENODD = 'evenodd';

    /**
     * `nonzero` - This value determines the "insideness" of a point on the canvas by drawing a ray from that point to
     * infinity in any direction and counting the number of path segments from the given shape that the ray crosses.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#FillRuleProperty
     */
    case NONZERO = 'nonzero';
}
