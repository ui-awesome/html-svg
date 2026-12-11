<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use InvalidArgumentException;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Svg\Internal\{HasDimensions, HasPosition};
use UIAwesome\Html\Svg\Tag\SvgBlock;
use UIAwesome\Html\Svg\Values\{CoordinateUnits, MaskType, SvgAttribute};

/**
 * Represents the SVG `<mask>` element for defining masking regions.
 *
 * Provides a concrete `<mask>` element implementation that returns {@see SvgBlock::MASK} and provides mask and geometry
 * attribute methods.
 *
 * The `<mask>` element defines a mask that can be applied to other elements.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/mask
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Mask extends BaseBlock
{
    use HasDimensions;
    use HasPosition;

    /**
     * Sets the SVG `maskContentUnits` attribute for the `<mask>` element.
     *
     * Creates a new instance with the specified mask content units value for the rendered element.
     *
     * @param CoordinateUnits|string|null $value Mask content units value (for example, 'userSpaceOnUse',
     * {@see CoordinateUnits} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `maskContentUnits` attribute.
     *
     * @see https://drafts.csswg.org/css-masking/#element-attrdef-mask-maskcontentunits
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function maskContentUnits(CoordinateUnits|string|null $value): static
    {
        Validator::oneOfEnum($value, CoordinateUnits::class, SvgAttribute::MASK_CONTENT_UNITS);

        return $this->addAttribute(SvgAttribute::MASK_CONTENT_UNITS, $value);
    }

    /**
     * Sets the SVG `mask-type` attribute for the `<mask>` element.
     *
     * Creates a new instance with the specified mask type value for the rendered element.
     *
     * @param MaskType|string|null $value Mask type value to set for the element. Accepts 'alpha', 'luminance',
     * {@see MaskType} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see MaskType} enum or string.
     *
     * @return static New instance with the updated `mask-type` attribute.
     *
     * @see https://drafts.csswg.org/css-masking/#element-attrdef-mask-mask-type
     * {@see MaskType} for predefined enum values.
     */
    public function maskType(MaskType|string|null $value): static
    {
        Validator::oneOfEnum($value, MaskType::class, SvgAttribute::MASK_TYPE);

        return $this->addAttribute(SvgAttribute::MASK_TYPE, $value);
    }

    /**
     * Sets the SVG `maskUnits` attribute for the `<mask>` element.
     *
     * Creates a new instance with the specified mask units value for the rendered element.
     *
     * @param CoordinateUnits|string|null $value Mask units value (for example, 'objectBoundingBox',
     * {@see CoordinateUnits} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see CoordinateUnits} enum or string.
     *
     * @return static New instance with the updated `maskUnits` attribute.
     *
     * @see https://drafts.csswg.org/css-masking/#element-attrdef-mask-maskunits
     * {@see CoordinateUnits} for predefined enum values.
     */
    public function maskUnits(CoordinateUnits|string|null $value): static
    {
        Validator::oneOfEnum($value, CoordinateUnits::class, SvgAttribute::MASK_UNITS);

        return $this->addAttribute(SvgAttribute::MASK_UNITS, $value);
    }

    /**
     * Returns the tag enumeration for the `<mask>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<mask>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::MASK;
    }
}
