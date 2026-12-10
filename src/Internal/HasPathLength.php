<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Internal;

use InvalidArgumentException;
use UIAwesome\Html\Helper\Validator;
use UIAwesome\Html\Mixin\HasAttributes;
use UIAwesome\Html\Svg\Exception\Message;
use UIAwesome\Html\Svg\Values\SvgAttribute;

/**
 * Provides an immutable API for the SVG `pathLength` attribute.
 *
 * @mixin HasAttributes
 * @see https://www.w3.org/TR/SVG2/paths.html#PathLengthAttribute
 */
trait HasPathLength
{
    /**
     * Sets the SVG `pathLength` attribute for the element.
     *
     * Creates a new instance with the specified path length value for the rendered element.
     *
     * @param float|int|string|null $value Path length value (for example, '100', '50.5', or `null` to unset).
     *
     * @throws InvalidArgumentException If the provided value is not a positive number or `null`.
     *
     * @return static New instance with the updated `pathLength` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/paths.html#PathLengthAttribute
     */
    public function pathLength(float|int|string|null $value): static
    {
        if ($value !== null && Validator::positiveLike($value) === false) {
            throw new InvalidArgumentException(
                Message::VALUE_MUST_BE_POSITIVE_NUMBER_OR_NULL->getMessage(),
            );
        }

        return $this->addAttribute(SvgAttribute::PATH_LENGTH, $value);
    }
}
