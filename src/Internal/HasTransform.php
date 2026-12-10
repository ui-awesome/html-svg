<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `transform` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/coords.html#TransformProperty
 */
trait HasTransform
{
    /**
     * Sets the SVG `transform` attribute for the element.
     *
     * Creates a new instance with the specified transform value for the rendered element.
     *
     * @param string|null $value Transform value (for example, 'rotate(45)', 'scale(2)', or `null` to unset).
     *
     * @return static New instance with the updated `transform` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#TransformProperty
     */
    public function transform(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::TRANSFORM, $value);
    }
}
