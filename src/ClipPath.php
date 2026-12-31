<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use InvalidArgumentException;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasOpacity, HasTransform, SvgSyntax};
use uiawesome\html\svg\tag\SvgBlock;
use uiawesome\html\svg\values\{CoordinateUnits, SvgAttribute};

/**
 * Represents the SVG `<clipPath>` (clipping path) element for defining clipping paths.
 *
 * Provides a concrete `<clipPath>` element implementation that returns {@see SvgBlock::CLIP_PATH} and provides opacity
 * and transform attribute methods.
 *
 * The `<clipPath>` element defines a clipping path that can be applied to other SVG elements via the `clip-path`
 * property.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/clipPath
 * {@see BaseContainer} for the base implementation.
 */
final class ClipPath extends BaseContainer
{
    use HasOpacity;
    use HasTransform;

    /**
     * Sets the `clipPathUnits` attribute for the `<clipPath>` element.
     *
     * @param CoordinateUnits|string|null $value Clip path units value (for example, 'objectBoundingBox' or
     * 'userSpaceOnUse').
     *
     * @throws InvalidArgumentException if the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `clipPathUnits` property.
     *
     * @see https://drafts.csswg.org/css-masking-1/#element-attrdef-clippath-clippathunits
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function clipPathUnits(CoordinateUnits|string|null $value): self
    {
        SvgSyntax::exactKeyword($value, CoordinateUnits::class, SvgAttribute::CLIP_PATH_UNITS);

        return $this->addAttribute(SvgAttribute::CLIP_PATH_UNITS, $value);
    }

    /**
     * Returns the tag enumeration for the `<clipPath>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<clipPath>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::CLIP_PATH;
    }
}
