<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{
    HasDimensions,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasReferencePoint,
    HasTransform,
    HasViewBox,
};
use uiawesome\html\svg\tag\SvgBlock;

/**
 * Represents the SVG `<symbol>` element for reusable symbol definitions.
 *
 * Provides a concrete `<symbol>` element implementation that returns {@see SvgBlock::SYMBOL} and provides view,
 * geometry, reference point, and presentation attribute methods.
 *
 * The `<symbol>` element defines graphical template objects that can be instantiated with the `<use>` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/symbol
 * {@see BaseContainer} for the base implementation.
 */
final class Symbol extends BaseContainer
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
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::SYMBOL;
    }
}
