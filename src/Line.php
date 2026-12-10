<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{
    HasEndpoints,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasStroke,
    HasTransform,
    RendersEmptySvg,
};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<line>` (line) element for rendering straight lines.
 *
 * Provides a concrete `<line>` element implementation that returns `SvgVoid::LINE` and provides geometry, paint, and
 * transform attribute methods.
 *
 * The `<line>` element is an SVG basic shape used to draw a straight line between two points.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/line
 * {@see BaseVoid} for the base implementation.
 */
final class Line extends BaseVoid
{
    use HasEndpoints;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<line>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<line>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::LINE;
    }
}
