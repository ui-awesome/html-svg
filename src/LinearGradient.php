<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasEndpoints, HasGradient};
use uiawesome\html\svg\tag\SvgBlock;

/**
 * Represents the SVG `<linearGradient>` (linearGradient) element for defining linear gradients.
 *
 * Provides a concrete `<linearGradient>` element implementation that returns {@see SvgBlock::LINEAR_GRADIENT} and
 * provides gradient and coordinate attribute methods.
 *
 * The `<linearGradient>` element defines a linear gradient with coordinates and gradient attributes.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/linearGradient
 * {@see BaseContainer} for the base implementation.
 */
final class LinearGradient extends BaseContainer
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
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::LINEAR_GRADIENT;
    }
}
