<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use InvalidArgumentException;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasDimensions, HasPosition, SvgSyntax};
use uiawesome\html\svg\tag\SvgBlock;
use uiawesome\html\svg\values\{CoordinateUnits, SvgAttribute};

/**
 * Represents the SVG `<filter>` (filter) element for defining filter effects.
 *
 * Provides a concrete `<filter>` element implementation that returns {@see SvgBlock::FILTER} and provides filter and
 * geometry attribute methods.
 *
 * The `<filter>` element defines a filter that can be applied to other elements.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/filter
 * {@see BaseContainer} for the base implementation.
 */
final class Filter extends BaseContainer
{
    use HasDimensions;
    use HasPosition;

    /**
     * Sets the `filterUnits` attribute for the `<filter>` element.
     *
     * @param CoordinateUnits|string|null $value Filter units value (for example, 'objectBoundingBox' or
     * 'userSpaceOnUse').
     *
     * @throws InvalidArgumentException if the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `filterUnits` property.
     *
     * @see https://drafts.csswg.org/filter-effects-1/#element-attrdef-filter-filterunits
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function filterUnits(CoordinateUnits|string|null $value): self
    {
        SvgSyntax::exactKeyword($value, CoordinateUnits::class, SvgAttribute::FILTER_UNITS);

        return $this->addAttribute(SvgAttribute::FILTER_UNITS, $value);
    }

    /**
     * Sets the `primitiveUnits` attribute for the `<filter>` element.
     *
     * @param CoordinateUnits|string|null $value Primitive units value (for example, 'objectBoundingBox' or
     * 'userSpaceOnUse').
     *
     * @throws InvalidArgumentException if the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `primitiveUnits` property.
     *
     * @see https://drafts.csswg.org/filter-effects-1/#element-attrdef-filter-primitiveunits
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function primitiveUnits(CoordinateUnits|string|null $value): self
    {
        SvgSyntax::exactKeyword($value, CoordinateUnits::class, SvgAttribute::PRIMITIVE_UNITS);

        return $this->addAttribute(SvgAttribute::PRIMITIVE_UNITS, $value);
    }

    /**
     * Returns the tag enumeration for the `<filter>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<filter>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::FILTER;
    }
}
