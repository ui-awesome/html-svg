<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{BaseSvgVoid, HasFill, HasOpacity, HasPathLength, HasPoints, HasStroke, HasTransform};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<polyline>` (polyline) element for rendering polylines.
 *
 * Provides a concrete `<polyline>` element implementation that returns {@see SvgVoid::POLYLINE} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<polyline>` element is an SVG basic shape used to create a series of connected line segments.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/polyline
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Polyline extends BaseSvgVoid
{
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPoints;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<polyline>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<polyline>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::POLYLINE;
    }
}
