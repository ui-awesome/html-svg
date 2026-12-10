<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Svg\Internal\{HasEndpoints, HasGradient};
use UIAwesome\Html\Svg\Tag\SvgBlock;

/**
 * Represents the SVG `<linearGradient>` (linearGradient) element for defining linear gradients.
 *
 * Provides a concrete `<linearGradient>` element implementation that returns {@see SvgBlock::LINEAR_GRADIENT} and
 * provides gradient and coordinate attribute methods.
 *
 * The `<linearGradient>` element defines a linear gradient with coordinates and gradient attributes.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/linearGradient
 * {@see BaseBlock} for the base block-level implementation.
 */
final class LinearGradient extends BaseBlock
{
    use HasEndpoints;
    use HasGradient;

    /**
     * Returns the tag enumeration for the `<linearGradient>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<linearGradient>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::LINEAR_GRADIENT;
    }
}
