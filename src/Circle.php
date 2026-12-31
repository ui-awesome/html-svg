<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{
    BaseSvgVoid,
    HasCenter,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasRadius,
    HasStroke,
    HasTransform,
};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<circle>` (circle) element for rendering circles.
 *
 * Provides a concrete `<circle>` element implementation that returns {@see SvgVoid::CIRCLE} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<circle>` element is an SVG basic shape used to create circles based on a center point and a radius.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/circle
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Circle extends BaseSvgVoid
{
    use HasCenter;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasRadius;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<circle>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<circle>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::CIRCLE;
    }
}
