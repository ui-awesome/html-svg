<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasFill, HasOpacity, HasStroke, HasTransform};
use uiawesome\html\svg\tag\SvgBlock;

/**
 * Represents the SVG `<g>` (group) element for grouping and transforming SVG content.
 *
 * Provides a concrete `<g>` element implementation that returns {@see SvgBlock::G} and provides paint and transform
 * attribute methods.
 *
 * The `<g>` element groups SVG shapes and other elements, allowing shared attributes and transforms.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/g
 * {@see BaseContainer} for the base implementation.
 */
final class G extends BaseContainer
{
    use HasFill;
    use HasOpacity;
    use HasStroke;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<g>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<g>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::G;
    }
}
