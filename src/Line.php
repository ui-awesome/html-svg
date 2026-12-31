<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{
    BaseSvgVoid,
    HasEndpoints,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasStroke,
    HasTransform,
};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<line>` (line) element for rendering straight lines.
 *
 * Provides a concrete `<line>` element implementation that returns `SvgVoid::LINE` and provides geometry, paint, and
 * transform attribute methods.
 *
 * The `<line>` element is an SVG basic shape used to draw a straight line between two points.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/line
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Line extends BaseSvgVoid
{
    use HasEndpoints;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<line>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<line>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::LINE;
    }
}
