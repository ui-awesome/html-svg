<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use InvalidArgumentException;
use Override;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\svg\internal\{HasCenter, HasGradient, HasOpacity, HasRadius, SvgSyntax};
use uiawesome\html\svg\tag\SvgBlock;
use uiawesome\html\svg\values\SvgAttribute;

/**
 * Represents the SVG `<radialGradient>` element for defining radial gradients.
 *
 * Provides a concrete `<radialGradient>` element implementation that returns {@see SvgBlock::RADIAL_GRADIENT} and
 * provides gradient and geometry attribute methods.
 *
 * The `<radialGradient>` element defines a radial gradient that can be referenced by `fill` and `stroke`.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Reference/Element/radialGradient
 * {@see BaseContainer} for the base implementation.
 */
final class RadialGradient extends BaseContainer
{
    use HasCenter;
    use HasGradient;
    use HasOpacity;
    use HasRadius;

    /**
     * Sets the SVG `fr` attribute for the element.
     *
     * @param float|int|string|null $value Start circle radius value (for example, '25', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `fr` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#RadialGradientElementFRAttribute
     */
    public function fr(float|int|string|null $value): static
    {
        SvgSyntax::LENGTH->validate($value, SvgAttribute::FR);

        return $this->addAttribute(SvgAttribute::FR, $value);
    }

    /**
     * Sets the SVG `fx` attribute for the element.
     *
     * @param float|int|string|null $value Start circle x-coordinate value (for example, '50', '50%', or `null` to
     * unset).
     *
     * @return static New instance with the updated `fx` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#RadialGradientElementFXAttribute
     */
    public function fx(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FX, $value);
    }

    /**
     * Sets the SVG `fy` attribute for the element.
     *
     * @param float|int|string|null $value Start circle y-coordinate value (for example, '50', '50%', or `null` to
     * unset).
     *
     * @return static New instance with the updated `fy` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#RadialGradientElementFYAttribute
     */
    public function fy(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FY, $value);
    }

    /**
     * Returns the tag enumeration for the `<radialGradient>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<radialGradient>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::RADIAL_GRADIENT;
    }
}
