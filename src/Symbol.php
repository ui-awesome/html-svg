<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Svg\Internal\{
    HasDimensions,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasReferencePoint,
    HasTransform,
    HasViewBox,
};
use UIAwesome\Html\Svg\Tag\SvgBlock;

/**
 * Represents the SVG `<symbol>` element for reusable symbol definitions.
 *
 * Provides a concrete `<symbol>` element implementation that returns {@see SvgBlock::SYMBOL} and provides view,
 * geometry, reference point, and presentation attribute methods.
 *
 * The `<symbol>` element defines graphical template objects that can be instantiated with the `<use>` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/symbol
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Symbol extends BaseBlock
{
    use HasDimensions;
    use HasOpacity;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasReferencePoint;
    use HasTransform;
    use HasViewBox;

    /**
     * Returns the tag enumeration for the `<symbol>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<symbol>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::SYMBOL;
    }
}
