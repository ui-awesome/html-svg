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
 * Represents the SVG `<polyline>` (polyline) element for rendering polylines.
 *
 * Provides a concrete `<polyline>` element implementation that returns {@see SvgVoid::POLYLINE} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<polyline>` element is an SVG basic shape used to create a series of connected line segments.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/polyline
 * {@see BaseVoid} for the base implementation.
 */
final class Polyline extends BaseVoid
{
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPoints;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<polyline>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<polyline>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::POLYLINE;
    }
}
