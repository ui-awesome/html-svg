<?php

declare(strict_types=1);

namespace uiawesome\html\svg\values;

/**
 * Represents literal string values for the SVG `stroke-linecap` attribute.
 *
 * Provides the keyword values used by the `stroke-linecap` attribute.
 *
 * @see \uiawesome\html\svg\Circle::strokeLineCap()
 * @see \uiawesome\html\svg\Ellipse::strokeLineCap()
 * @see \uiawesome\html\svg\G::strokeLineCap()
 * @see \uiawesome\html\svg\Line::strokeLineCap()
 * @see \uiawesome\html\svg\Path::strokeLineCap()
 * @see \uiawesome\html\svg\Polygon::strokeLineCap()
 * @see \uiawesome\html\svg\Polyline::strokeLineCap()
 * @see \uiawesome\html\svg\Rect::strokeLineCap()
 * @see \uiawesome\html\svg\Text::strokeLineCap()
 */
enum StrokeLineCap: string
{
    /**
     * `butt` - Stroke is squared off at the endpoint of the path. This is the default value.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineCaps
     */
    case BUTT = 'butt';

    /**
     * `round` - Stroke is rounded at the endpoint of the path.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineCaps
     */
    case ROUND = 'round';

    /**
     * `square` - Stroke continues beyond the endpoint of the path for a distance equal to half the stroke width.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#LineCaps
     */
    case SQUARE = 'square';
}
