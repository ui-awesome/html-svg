<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use InvalidArgumentException;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\{CoordinateUnits, SpreadMethod, SvgAttribute};

/**
 * Provides an immutable API for the SVG `gradientTransform`, `gradientUnits` and `spreadMethod` attributes.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/pservers.html#LinearGradientElementGradientUnitsAttribute
 */
trait HasGradient
{
    /**
     * Sets the SVG `gradientTransform` attribute for the gradient element.
     *
     * Creates a new instance with the specified gradient transform value for the rendered element.
     *
     * @param string|null $value Transform value (for example, 'rotate(45)', 'scale(2)', or `null` to unset).
     *
     * @return static New instance with the updated `gradientTransform` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#LinearGradientElementGradientTransformAttribute
     */
    public function gradientTransform(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::GRADIENT_TRANSFORM, $value);
    }

    /**
     * Sets the SVG `gradientUnits` attribute for the gradient element.
     *
     * Creates a new instance with the specified gradient units value for the rendered element.
     *
     * @param CoordinateUnits|string|null $value Gradient units value (for example, 'userSpaceOnUse',
     * {@see CoordinateUnits} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `gradientUnits` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#LinearGradientElementGradientUnitsAttribute
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function gradientUnits(CoordinateUnits|string|null $value): static
    {
        Validator::oneOfEnum($value, CoordinateUnits::class, SvgAttribute::GRADIENT_UNITS);

        return $this->addAttribute(SvgAttribute::GRADIENT_UNITS, $value);
    }

    /**
     * Sets the SVG `spreadMethod` attribute for the gradient element.
     *
     * Creates a new instance with the specified spread method value for the rendered element.
     *
     * @param SpreadMethod|string|null $value Spread method value (for example, 'pad', {@see SpreadMethod} enum, or
     * `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see SpreadMethod} enum or string.
     *
     * @return static New instance with the updated `spreadMethod` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#LinearGradientElementSpreadMethodAttribute
     * {@see SpreadMethod} for predefined enum values.
     */
    public function spreadMethod(SpreadMethod|string|null $value): static
    {
        Validator::oneOfEnum($value, SpreadMethod::class, SvgAttribute::SPREAD_METHOD);

        return $this->addAttribute(SvgAttribute::SPREAD_METHOD, $value);
    }
}
