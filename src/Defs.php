<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Svg\Tag\SvgBlock;

/**
 * Represents the SVG `<defs>` (defs) element for defining graphical object definitions.
 *
 * Provides a concrete `<defs>` element implementation that returns {@see SvgBlock::DEFS} and renders child definitions
 * without direct output.
 *
 * The `<defs>` element is used to store graphical objects that will be used at a later time. Objects created inside a
 * `<defs>` element are not rendered directly.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/defs
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Defs extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<defs>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<defs>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::DEFS;
    }
}
