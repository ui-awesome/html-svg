<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use Stringable;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\svg\values\SvgAttribute;
use UnitEnum;

/**
 * Provides an immutable API for the SVG `href` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Reference/Attribute/href
 */
trait HasHref
{
    /**
     * Sets the `href` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value URL, path, or fragment, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `href` attribute.
     */
    public function href(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(SvgAttribute::HREF, $value);
    }
}
