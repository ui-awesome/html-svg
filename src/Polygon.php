<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{
    HasFill,
    HasOpacity,
    HasPathLength,
    HasPoints,
    HasStroke,
    HasTransform,
    RendersEmptySvg,
};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<polygon>` (polygon) element for rendering polygons.
 *
 * Provides a concrete `<polygon>` element implementation that returns {@see SvgVoid::POLYGON} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<polygon>` element is an SVG basic shape used to create closed shapes defined by a list of points.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/polygon
 * {@see BaseVoid} for the base implementation.
 */
final class Polygon extends BaseVoid
{
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPoints;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<polygon>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<polygon>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::POLYGON;
    }
}
