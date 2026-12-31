<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use InvalidArgumentException;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasDimensions, HasHref, HasPosition, HasPreserveAspectRatio, HasViewBox, SvgSyntax};
use uiawesome\html\svg\tag\SvgBlock;
use uiawesome\html\svg\values\{CoordinateUnits, SvgAttribute};

/**
 * Represents the SVG `<pattern>` element for defining reusable patterns.
 *
 * Provides a concrete `<pattern>` element implementation that returns {@see SvgBlock::PATTERN} and provides geometry,
 * linking, pattern, and view attribute methods.
 *
 * The `<pattern>` element defines a pattern that can be referenced by `fill` and `stroke` attributes.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/pattern
 * {@see BaseContainer} for the base implementation.
 */
final class Pattern extends BaseContainer
{
    use HasDimensions;
    use HasHref;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasViewBox;

    /**
     * Sets the SVG `patternContentUnits` attribute for the `<pattern>` element.
     *
     * @param CoordinateUnits|string|null $value Pattern content units value (for example, 'userSpaceOnUse',
     * {@see CoordinateUnits} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `patternContentUnits` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#PatternElementPatternContentUnitsAttribute
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function patternContentUnits(CoordinateUnits|string|null $value): static
    {
        SvgSyntax::exactKeyword($value, CoordinateUnits::class, SvgAttribute::PATTERN_CONTENT_UNITS);

        return $this->addAttribute(SvgAttribute::PATTERN_CONTENT_UNITS, $value);
    }

    /**
     * Sets the SVG `patternTransform` attribute for the `<pattern>` element.
     *
     * @param string|null $value Transform value (for example, 'rotate(45)', 'scale(2)', or `null` to unset).
     *
     * @return static New instance with the updated `patternTransform` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#PatternElementPatternTransformAttribute
     */
    public function patternTransform(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::PATTERN_TRANSFORM, $value);
    }

    /**
     * Sets the SVG `patternUnits` attribute for the `<pattern>` element.
     *
     * @param CoordinateUnits|string|null $value Pattern units value (for example, 'objectBoundingBox',
     * {@see CoordinateUnits} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `patternUnits` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#PatternElementPatternUnitsAttribute
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function patternUnits(CoordinateUnits|string|null $value): static
    {
        SvgSyntax::exactKeyword($value, CoordinateUnits::class, SvgAttribute::PATTERN_UNITS);

        return $this->addAttribute(SvgAttribute::PATTERN_UNITS, $value);
    }

    /**
     * Returns the tag enumeration for the `<pattern>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<pattern>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::PATTERN;
    }
}
