<?php

declare(strict_types=1);

namespace uiawesome\html\svg\values;

/**
 * Represents literal string values for the SVG `stroke-linejoin` attribute.
 *
 * Provides the keyword values used by the `stroke-linejoin` attribute.
 *
 * @see \uiawesome\html\svg\Circle::strokeLineJoin()
 * @see \uiawesome\html\svg\Ellipse::strokeLineJoin()
 * @see \uiawesome\html\svg\G::strokeLineJoin()
 * @see \uiawesome\html\svg\Line::strokeLineJoin()
 * @see \uiawesome\html\svg\Path::strokeLineJoin()
 * @see \uiawesome\html\svg\Polygon::strokeLineJoin()
 * @see \uiawesome\html\svg\Polyline::strokeLineJoin()
 * @see \uiawesome\html\svg\Rect::strokeLineJoin()
 * @see \uiawesome\html\svg\Text::strokeLineJoin()
 */
enum StrokeLineJoin: string
{
    /**
     * `bevel` - Stroke is squared off at the join.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineJoin
     */
    case BEVEL = 'bevel';

    /**
     * `miter` - Stroke is extended to a sharp point.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineJoin
     */
    case MITER = 'miter';

    /**
     * `round` - Stroke is rounded at the join.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineJoin
     */
    case ROUND = 'round';
}
