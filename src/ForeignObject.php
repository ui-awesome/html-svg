<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Svg\Internal\{HasDimensions, HasOpacity, HasPosition, HasTransform};
use UIAwesome\Html\Svg\Tag\SvgBlock;

/**
 * Represents the SVG `<foreignObject>` (foreignObject) element for rendering foreign content.
 *
 * Provides a concrete `<foreignObject>` element implementation that returns {@see SvgBlock::FOREIGN_OBJECT} and
 * provides geometry, presentation, and transform attribute methods.
 *
 * The `<foreignObject>` element allows embedding external content within SVG.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/foreignObject
 * {@see BaseBlock} for the base block-level implementation.
 */
final class ForeignObject extends BaseBlock
{
    use HasDimensions;
    use HasOpacity;
    use HasPosition;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<foreignObject>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<foreignObject>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::FOREIGN_OBJECT;
    }
}
