<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{HasCenter, HasFill, HasOpacity, HasRadius, HasStroke, HasTransform, RendersEmptySvg};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<circle>` (circle) element for rendering circles.
 *
 * Provides a concrete `<circle>` element implementation that returns {@see SvgVoid::CIRCLE} and provides geometry,
 * paint, and transform attribute methods.
 *
 * The `<circle>` element is an SVG basic shape used to create circles based on a center point and a radius.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/circle
 * {@see BaseVoid} for the base implementation.
 */
final class Circle extends BaseVoid
{
    use HasCenter;
    use HasFill;
    use HasOpacity;
    use HasRadius;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<circle>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<circle>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::CIRCLE;
    }
}
