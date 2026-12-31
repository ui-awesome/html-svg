<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\svg\internal\{BaseSvgVoid, HasDimensions, HasHref, HasOpacity, HasPosition, HasTransform};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<use>` (use) element for referencing and reusing SVG fragments.
 *
 * Provides a concrete `<use>` element implementation that returns {@see SvgVoid::USES} and provides linking, geometry,
 * presentation, and transform attribute methods.
 *
 * The `<use>` element references an existing element and renders it at the specified location.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/use
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Uses extends BaseSvgVoid
{
    use HasDimensions;
    use HasHref;
    use HasOpacity;
    use HasPosition;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<use>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<use>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::USES;
    }
}
