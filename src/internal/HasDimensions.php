<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;
use UnitEnum;

/**
 * Provides an immutable API for the SVG `width` and `height` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Reference/Attribute/width
 */
trait HasDimensions
{
    /**
     * Sets the `height` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Height value (for example, '24', '1.5em',
     * '50%', 'auto', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `height` attribute.
     */
    public function height(float|int|string|Stringable|UnitEnum|null $value): static
    {
        SvgSyntax::SIZE->validate($value, SvgAttribute::HEIGHT);

        return $this->addAttribute(SvgAttribute::HEIGHT, $value);
    }

    /**
     * Sets the `width` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Width value (for example, '24', '1.5em',
     * '50%', 'auto', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `width` attribute.
     */
    public function width(float|int|string|Stringable|UnitEnum|null $value): static
    {
        SvgSyntax::SIZE->validate($value, SvgAttribute::WIDTH);

        return $this->addAttribute(SvgAttribute::WIDTH, $value);
    }
}
