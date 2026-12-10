<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{HasFill, HasOpacity, HasPathLength, HasStroke, HasTransform, RendersEmptySvg};
use UIAwesome\Html\Svg\Tag\SvgVoid;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Represents the SVG `<path>` (path) element for rendering complex shapes.
 *
 * Provides a concrete `<path>` element implementation that returns {@see SvgVoid::PATH} and provides path, paint, and
 * transform attribute methods.
 *
 * The `<path>` element draws arbitrary shapes defined by a path data string.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/path
 */
final class Path extends BaseVoid
{
    use HasFill;
    use HasOpacity;
    use HasPathLength;
    use HasStroke;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Sets the SVG `d` attribute for the element.
     *
     * Creates a new instance with the specified path data value for the rendered element.
     *
     * @param string|null $value Path data string (for example, 'M10 10 H 90 V 90 H 10 Z', or `null` to unset).
     *
     * @return static New instance with the updated `d` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/paths.html#DAttribute
     */
    public function d(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::D, $value);
    }

    /**
     * Returns the tag enumeration for the `<path>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<path>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::PATH;
    }
}
