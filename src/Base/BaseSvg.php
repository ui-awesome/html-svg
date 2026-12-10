<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg\Base;

use DOMDocument;
use DOMElement;
use InvalidArgumentException;
use RuntimeException;
use Stringable;
use UIAwesome\Html\Core\Element\BaseBlock;
use UIAwesome\Html\Core\Html;
use UIAwesome\Html\Helper\{Attributes, Encode, Enum};
use UIAwesome\Html\Svg\Exception\Message;
use UIAwesome\Html\Svg\Internal\{
    HasDimensions,
    HasFill,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasStroke,
    HasTransform,
    HasViewBox,
};
use UIAwesome\Html\Svg\Values\SvgAttribute;
use uiawesome\svgsanitizer\Sanitizer;

use function assert;
use function file_get_contents;
use function is_string;

/**
 * Base class for constructing `<svg>` elements.
 *
 * Provides the shared implementation for SVG container rendering, including attribute handling, content management, and
 * immutable updates.
 *
 * Intended for SVG classes that need SVG container behavior with file-backed rendering and attribute processing.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/svg
 * {@see BaseBlock} for the base block-level implementation.
 * {@see SvgAttribute} for supported SVG attributes.
 */
abstract class BaseSvg extends BaseBlock implements Stringable
{
    use HasDimensions;
    use HasFill;
    use HasOpacity;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasStroke;
    use HasTransform;
    use HasViewBox;

    /**
     * Path to the SVG file to be loaded and rendered.
     */
    private string $filePath = '';

    /**
     * Sets the file path for the SVG file to be rendered.
     *
     * Creates a new instance with the specified file path property value, supporting explicit assignment of SVG file
     * paths.
     *
     * @param string $value Path to the SVG file.
     *
     * @return static New instance with the updated `filePath` property.
     */
    public function filePath(string $value): static
    {
        $new = clone $this;
        $new->filePath = $value;

        return $new;
    }

    /**
     * Overrides the attribute retrieval to filter out the `title` attribute.
     *
     * This ensures `title` attribute is never rendered as a standard SVG attribute, without modifying the internal
     * state of the object.
     *
     * @return mixed[] Filtered attributes array without `title` attribute.
     */
    public function getAttributes(): array
    {
        $attributes = parent::getAttributes();

        unset($attributes['title']);

        return $attributes;
    }

    /**
     * Retrieves the content of the SVG element, injecting a `<title>` element when defined.
     *
     * Overrides the base implementation to intercept the `title` attribute. If present, it creates a `<title>` element
     * and prepends it to the content before the remaining SVG content.
     *
     * @return string Combined content string with the `title` attribute injected.
     */
    public function getContent(): string
    {
        $content = '';

        $titleAttribute = $this->getTitleAttribute();

        if ($titleAttribute !== '') {
            $content = Html::element(SvgAttribute::TITLE, Encode::content($titleAttribute), []) . PHP_EOL;
        }

        return $content . parent::getContent();
    }

    /**
     * Sets the `xmlns` attribute for the SVG element.
     *
     * Creates a new instance with the specified XML namespace URI for the rendered `<svg>` element.
     *
     * The `xmlns` attribute is typically used on the outermost `<svg>` element.
     *
     * @param string|null $value XML namespace URI.
     *
     * @return static New instance with the updated `xmlns` attribute.
     *
     * @see https://svgwg.org/svg2-draft/struct.html#Namespace
     */
    public function xmlns(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::XMLNS, $value);
    }

    /**
     * Pre-run validation for SVG rendering.
     *
     * Ensures at least one source of content is provided: either the `filePath` property or the internal `content`.
     *
     * @throws InvalidArgumentException if both `filePath` and `content` are empty.
     *
     * @return bool `true` when preconditions are satisfied and the parent pre-run succeeds.
     */
    protected function beforeRun(): bool
    {
        if ($this->isBeginExecuted() === false && $this->filePath === '' && $this->content === '') {
            throw new InvalidArgumentException(
                Message::CONTENT_AND_FILEPATH_CANNOT_BE_BOTH_EMPTY->getMessage(),
            );
        }

        return parent::beforeRun();
    }

    /**
     * Executes the rendering routine for the SVG element.
     *
     * If a `filePath` is configured the SVG content is loaded, sanitized, and injected into the current document. When
     * no `filePath` is provided the parent's run method is used.
     *
     * @return string Rendered SVG string or parent's result.
     */
    protected function run(): string
    {
        if ($this->filePath !== '') {
            $svg = $this->renderSvg();

            return $svg !== false ? $svg : '';
        }

        return parent::run();
    }

    /**
     * Extracts and validates the `title` attribute value.
     *
     * Normalizes the attribute using {@see Enum::normalizeValue} and ensures the value is either `null` or a string.
     *
     * @throws InvalidArgumentException if the `title` attribute exists but is not a string nor `null`.
     *
     * @return string Validated title value or empty string when absent.
     */
    private function getTitleAttribute(): string
    {
        if (isset($this->attributes['title'])) {
            $content = Enum::normalizeValue($this->attributes['title']);

            if ($content !== null && is_string($content) === false) {
                throw new InvalidArgumentException(
                    Message::TITLE_ATTRIBUTE_MUST_BE_STRING_OR_NULL->getMessage(),
                );
            }
        }

        return $content ?? '';
    }

    /**
     * Loads the SVG file and rebuilds it with {@see Sanitizer}, returning the root SVG DOM element.
     *
     * Only the static icon subset of `ui-awesome/svg-sanitizer` is kept: elements and attributes outside it, such as
     * `class`, `id`, `style`, `<defs>`, gradients, `<use>` and `<text>`, are discarded.
     *
     * @param DOMDocument $svg DOMDocument instance for SVG parsing.
     *
     * @throws RuntimeException if the file cannot be read or the sanitizer rejects the document.
     *
     * @return DOMElement Root element of the sanitized SVG document.
     */
    private function loadSvgFile(DOMDocument $svg): DOMElement
    {
        $fileSvg = @file_get_contents($this->filePath);

        if ($fileSvg === false) {
            throw new RuntimeException(
                Message::FAILED_TO_READ_FILE->getMessage($this->filePath),
            );
        }

        static $sanitizer = new Sanitizer();

        $cleanedSvg = $sanitizer->sanitize($fileSvg);

        if ($cleanedSvg === false) {
            throw new RuntimeException(
                Message::FAILED_TO_SANITIZE_SVG->getMessage($this->filePath),
            );
        }

        // A successful sanitization always serializes the SVG root, so the markup is never empty.
        assert($cleanedSvg !== '');

        $svg->loadXML($cleanedSvg, LIBXML_NOBLANKS);

        $root = $svg->documentElement;

        // The sanitizer accepts only documents with a single SVG root.
        assert($root instanceof DOMElement);

        return $root;
    }

    /**
     * Renders the SVG by loading, sanitizing, and injecting normalized attributes and title.
     *
     * @return false|string Serialized SVG string on success or `false` when rendering failed.
     */
    private function renderSvg(): false|string
    {
        $svg = new DOMDocument();

        $renderedSvg = $this->loadSvgFile($svg);

        $normalizedAttributes = Attributes::normalizeAttributes($this->getAttributes(), false);

        $titleAttribute = $this->getTitleAttribute();

        if ($titleAttribute !== '') {
            $titleNode = $svg->createElement('title');

            $titleNode->appendChild($svg->createTextNode($titleAttribute));

            if ($renderedSvg->firstChild !== null) {
                $renderedSvg->insertBefore($titleNode, $renderedSvg->firstChild);
            } else {
                $renderedSvg->appendChild($titleNode);
            }
        }

        foreach ($normalizedAttributes as $name => $value) {
            $attributeValue = $value === true ? $name : $value;

            if ($name !== 'title') {
                $renderedSvg->setAttribute($name, (string) $attributeValue);
            }
        }

        return $svg->saveXML($renderedSvg);
    }
}
