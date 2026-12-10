<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Svg\Internal\{HasFill, HasOpacity, HasStroke, HasTransform};
use UIAwesome\Html\Svg\Tag\SvgBlock;

/**
 * Represents the SVG `<g>` (group) element for grouping and transforming SVG content.
 *
 * Provides a concrete `<g>` element implementation that returns {@see SvgBlock::G} and provides paint and transform
 * attribute methods.
 *
 * The `<g>` element groups SVG shapes and other elements, allowing shared attributes and transforms.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/g
 * {@see BaseBlock} for the base block-level implementation.
 */
final class G extends BaseBlock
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
    protected function getTag(): BackedEnum
    {
        return SvgBlock::G;
    }
}
