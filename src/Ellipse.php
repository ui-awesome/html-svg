<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{
    HasCenter,
    HasFill,
    HasOpacity,
    HasPathLength,
    HasRadii,
    HasStroke,
    HasTransform,
    RendersEmptySvg,
};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<ellipse>` (ellipse) element for rendering ellipses.
 *
 * Provides a concrete `<ellipse>` element implementation that returns {@see SvgVoid::ELLIPSE} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<ellipse>` element is an SVG basic shape used to create ellipses based on a center point and two radii.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/ellipse
 * {@see BaseVoid} for the base implementation.
 */
final class Ellipse extends BaseVoid
{
    use HasCenter;
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasRadii;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<ellipse>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<ellipse>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::ELLIPSE;
    }
}
