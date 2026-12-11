<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use InvalidArgumentException;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Svg\Internal\{HasOpacity, HasPreserveAspectRatio, HasReferencePoint, HasTransform, HasViewBox};
use UIAwesome\Html\Svg\Tag\SvgBlock;
use UIAwesome\Html\Svg\Values\{MarkerUnits, Orient, SvgAttribute};

/**
 * Represents the SVG `<marker>` element for defining arrowheads and other markers.
 *
 * Provides a concrete `<marker>` element implementation that returns {@see SvgBlock::MARKER} and provides marker, view,
 * and presentation attribute methods.
 *
 * The `<marker>` element defines a marker that can be attached to lines, polylines, and polygons.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/marker
 * {@see BaseBlock} for the base block-level implementation.
 */
final class Marker extends BaseBlock
{
    use HasOpacity;
    use HasPreserveAspectRatio;
    use HasReferencePoint;
    use HasTransform;
    use HasViewBox;

    /**
     * Sets the SVG `markerHeight` attribute for the marker element.
     *
     * Creates a new instance with the specified marker height value for the rendered element.
     *
     * @param float|int|string|null $value Marker height value (for example, '3', '10%', or `null` to unset).
     *
     * @return static New instance with the updated `markerHeight` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementMarkerHeightAttribute
     */
    public function markerHeight(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::MARKER_HEIGHT, $value);
    }

    /**
     * Sets the SVG `markerUnits` attribute for the marker element.
     *
     * Creates a new instance with the specified marker units value for the rendered element.
     *
     * @param MarkerUnits|string|null $value Marker units value (for example, 'strokeWidth', {@see MarkerUnits} enum, or
     * `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see MarkerUnits} enum or string.
     *
     * @return static New instance with the updated `markerUnits` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementMarkerUnitsAttribute
     * {@see MarkerUnits} for predefined enum values.
     */
    public function markerUnits(MarkerUnits|string|null $value): static
    {
        Validator::oneOfEnum($value, MarkerUnits::class, SvgAttribute::MARKER_UNITS);

        return $this->addAttribute(SvgAttribute::MARKER_UNITS, $value);
    }

    /**
     * Sets the SVG `markerWidth` attribute for the marker element.
     *
     * Creates a new instance with the specified marker width value for the rendered element.
     *
     * @param float|int|string|null $value Marker width value (for example, '3', '10%', or `null` to unset).
     *
     * @return static New instance with the updated `markerWidth` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementMarkerWidthAttribute
     */
    public function markerWidth(float|int|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::MARKER_WIDTH, $value);
    }

    /**
     * Sets the SVG `orient` attribute for the marker element.
     *
     * Creates a new instance with the specified orientation value for the rendered element.
     *
     * @param float|int|Orient|string|null $value Orient value (for example, 'auto', {@see Orient} enum, '45', or `null`
     * to unset).
     *
     * @return static New instance with the updated `orient` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#MarkerElementOrientAttribute
     * {@see Orient} for predefined keyword enum values.
     */
    public function orient(float|int|Orient|string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::ORIENT, $value);
    }

    /**
     * Returns the tag enumeration for the `<marker>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<marker>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgBlock::MARKER;
    }
}
