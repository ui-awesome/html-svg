<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{
    HasDimensions,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasPosition,
    HasRadii,
    HasStroke,
    HasTransform,
    RendersEmptySvg,
};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<rect>` (rectangle) element for rendering rectangles.
 *
 * Provides a concrete `<rect>` element implementation that returns {@see SvgVoid::RECT} and provides geometry, paint,
 * and transform attribute methods.
 *
 * The `<rect>` element is an SVG basic shape used to create rectangles based on position and size attributes.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/rect
 * {@see BaseVoid} for the base implementation.
 */
final class Rect extends BaseVoid
{
    use HasDimensions;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasPosition;
    use HasRadii;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<rect>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<rect>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::RECT;
    }
}
