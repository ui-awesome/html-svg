<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasDimensions, HasOpacity, HasPosition, HasTransform};
use uiawesome\html\svg\tag\SvgBlock;

/**
 * Represents the SVG `<foreignObject>` (foreignObject) element for rendering foreign content.
 *
 * Provides a concrete `<foreignObject>` element implementation that returns {@see SvgBlock::FOREIGN_OBJECT} and
 * provides geometry, presentation, and transform attribute methods.
 *
 * The `<foreignObject>` element allows embedding external content within SVG.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/foreignObject
 * {@see BaseContainer} for the base implementation.
 */
final class ForeignObject extends BaseContainer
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
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::FOREIGN_OBJECT;
    }
}
