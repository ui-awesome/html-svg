<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\tag\SvgBlock;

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
 * {@see BaseContainer} for the base implementation.
 */
final class Defs extends BaseContainer
{
    /**
     * Returns the tag enumeration for the `<defs>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<defs>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::DEFS;
    }
}
