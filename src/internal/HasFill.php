<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use InvalidArgumentException;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\{FillRule, SvgAttribute};

/**
 * Provides an immutable API for the SVG `fill`, `fill-opacity` and `fill-rule` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://www.w3.org/TR/SVG2/painting.html#FillProperties
 */
trait HasFill
{
    /**
     * Sets the SVG `fill` attribute for the element.
     *
     * @param string|null $value Fill value (for example, 'red', 'url(#gradient1)', or `null` to unset).
     *
     * @return static New instance with the updated `fill` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#FillProperties
     */
    public function fill(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::FILL, $value);
    }

    /**
     * Sets SVG `fill-opacity` attribute for the element.
     *
     * @param float|int|string|null $value Fill opacity value (for example, '0.5', '50%', or `null` to unset).
     *
     * @throws InvalidArgumentException If the value is not a number or a percentage.
     *
     * @return static New instance with the updated `fill-opacity` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#FillOpacity
     */
    public function fillOpacity(float|int|string|null $value): static
    {
        SvgSyntax::OPACITY->validate($value, SvgAttribute::FILL_OPACITY);

        return $this->addAttribute(SvgAttribute::FILL_OPACITY, $value);
    }

    /**
     * Sets SVG `fill-rule` attribute for the element.
     *
     * @param FillRule|string|null $value Fill rule value to set for the element. Accepts 'nonzero', 'evenodd',
     * {@see FillRule} enum, or `null` to unset.
     *
     * @throws InvalidArgumentException If the provided value is not a valid {@see FillRule} enum or string.
     *
     * @return static New instance with the updated `fill-rule` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#WindingRule
     * {@see FillRule} for predefined enum values.
     */
    public function fillRule(FillRule|string|null $value): static
    {
        SvgSyntax::keyword($value, FillRule::class, SvgAttribute::FILL_RULE);

        return $this->addAttribute(SvgAttribute::FILL_RULE, $value);
    }
}
