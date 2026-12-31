<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use BackedEnum;
use Override;
use uiawesome\html\core\attribute\global\HasSharedAttributes;
use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\Attributes;

use function is_bool;
use function str_starts_with;

/**
 * Provides the base implementation for SVG elements without content, which render as self-closing XML.
 */
abstract class BaseSvgVoid extends BaseTag
{
    use HasAttributes;
    use HasSharedAttributes;

    /**
     * Returns the tag instance representing the SVG element.
     *
     * @return BackedEnum Tag instance for the SVG element.
     */
    abstract protected function getTag(): BackedEnum;

    /**
     * Renders a self-closing SVG element with XML-compatible attribute values.
     *
     * @return string Rendered SVG element.
     */
    #[Override]
    protected function run(): string
    {
        $tag = $this->getTag()->value;

        $attributes = '';

        foreach (Attributes::normalizeAttributes($this->getAttributes()) as $name => $value) {
            // Keep helper normalization and escaping, but XML does not allow minimized boolean attributes.
            $value = is_bool($value) ? $name : $value;
            $quote = $name === 'style' || str_starts_with($value, '{') || str_starts_with($value, '[') ? "'" : '"';
            $attributes .= " {$name}={$quote}{$value}{$quote}";
        }

        return "<{$tag}{$attributes}/>";
    }
}
