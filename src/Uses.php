<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{HasDimensions, HasHref, HasOpacity, HasPosition, HasTransform, RendersEmptySvg};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<use>` (use) element for referencing and reusing SVG fragments.
 *
 * Provides a concrete `<use>` element implementation that returns {@see SvgVoid::USES} and provides linking, geometry,
 * presentation, and transform attribute methods.
 *
 * The `<use>` element references an existing element and renders it at the specified location.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/use
 * {@see BaseVoid} for the base implementation.
 */
final class Uses extends BaseVoid
{
    use HasDimensions;
    use HasHref;
    use HasOpacity;
    use HasPosition;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<use>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<use>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::USES;
    }
}
