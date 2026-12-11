<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use InvalidArgumentException;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Values\{PreserveAspectRatio, SvgAttribute};

/**
 * Provides an immutable API for the SVG `preserveAspectRatio` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/coords.html#PreserveAspectRatioAttribute
 */
trait HasPreserveAspectRatio
{
    /**
     * Sets the SVG `preserveAspectRatio` attribute for the element.
     *
     * Creates a new instance with the specified preserve aspect ratio value for the rendered element.
     *
     * @param PreserveAspectRatio|string|null $value Preserve aspect ratio value (for example, 'xMidYMid meet',
     * {@see PreserveAspectRatio} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see PreserveAspectRatio} enum or string.
     *
     * @return static New instance with the updated `preserveAspectRatio` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#PreserveAspectRatioAttribute
     * {@see PreserveAspectRatio} for predefined enum values.
     */
    public function preserveAspectRatio(PreserveAspectRatio|string|null $value): static
    {
        Validator::oneOfEnum($value, PreserveAspectRatio::class, SvgAttribute::PRESERVE_ASPECT_RATIO);

        return $this->addAttribute(SvgAttribute::PRESERVE_ASPECT_RATIO, $value);
    }
}
