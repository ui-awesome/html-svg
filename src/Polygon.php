<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{BaseSvgVoid, HasFill, HasOpacity, HasPathLength, HasPoints, HasStroke, HasTransform};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<polygon>` (polygon) element for rendering polygons.
 *
 * Provides a concrete `<polygon>` element implementation that returns {@see SvgVoid::POLYGON} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<polygon>` element is an SVG basic shape used to create closed shapes defined by a list of points.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/polygon
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Polygon extends BaseSvgVoid
{
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPoints;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<polygon>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<polygon>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::POLYGON;
    }
}
