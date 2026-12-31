<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\{PreserveAspectRatio, SvgAttribute};

/**
 * Provides an immutable API for the SVG `preserveAspectRatio` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/coords.html#PreserveAspectRatioAttribute
 */
trait HasPreserveAspectRatio
{
    /**
     * Sets the SVG `preserveAspectRatio` attribute for the element.
     *
     * @param PreserveAspectRatio|string|null $value Preserve aspect ratio value (for example, 'xMidYMid meet',
     * {@see PreserveAspectRatio} enum, or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `preserveAspectRatio` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#PreserveAspectRatioAttribute
     * {@see PreserveAspectRatio} for predefined enum values.
     */
    public function preserveAspectRatio(PreserveAspectRatio|string|null $value): static
    {
        SvgSyntax::PRESERVE_ASPECT_RATIO->validate($value, SvgAttribute::PRESERVE_ASPECT_RATIO);

        return $this->addAttribute(SvgAttribute::PRESERVE_ASPECT_RATIO, $value);
    }
}
