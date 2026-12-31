<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{
    BaseSvgVoid,
    HasDimensions,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasPosition,
    HasRadii,
    HasStroke,
    HasTransform,
};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<rect>` (rectangle) element for rendering rectangles.
 *
 * Provides a concrete `<rect>` element implementation that returns {@see SvgVoid::RECT} and provides geometry, paint,
 * and transform attribute methods.
 *
 * The `<rect>` element is an SVG basic shape used to create rectangles based on position and size attributes.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/rect
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Rect extends BaseSvgVoid
{
    use HasDimensions;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPosition;
    use HasRadii;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<rect>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<rect>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::RECT;
    }
}
