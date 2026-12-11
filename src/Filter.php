<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use InvalidArgumentException;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Svg\Internal\{HasDimensions, HasPosition};
use UIAwesome\Html\Svg\Tag\SvgBlock;
use UIAwesome\Html\Svg\Values\{CoordinateUnits, SvgAttribute};

/**
 * Represents the SVG `<filter>` (filter) element for defining filter effects.
 *
 * Provides a concrete `<filter>` element implementation that returns {@see SvgBlock::FILTER} and provides filter and
 * geometry attribute methods.
 *
 * The `<filter>` element defines a filter that can be applied to other elements.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/filter
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Filter extends BaseBlock
{
    use HasDimensions;
    use HasPosition;

    /**
     * Sets the `filterUnits` attribute for the `<filter>` element.
     *
     * Creates a new instance with the specified filter units value for the rendered `<filter>` element.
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
        Validator::oneOfEnum($value, CoordinateUnits::class, SvgAttribute::FILTER_UNITS);

        return $this->addAttribute(SvgAttribute::FILTER_UNITS, $value);
    }

    /**
     * Sets the `primitiveUnits` attribute for the `<filter>` element.
     *
     * Creates a new instance with the specified primitive units value for the rendered `<filter>` element.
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
        Validator::oneOfEnum($value, CoordinateUnits::class, SvgAttribute::PRIMITIVE_UNITS);

        return $this->addAttribute(SvgAttribute::PRIMITIVE_UNITS, $value);
    }

    /**
     * Returns the tag enumeration for the `<filter>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<filter>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::FILTER;
    }
}
