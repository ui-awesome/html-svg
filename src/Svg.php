<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use DOMDocument;
use DOMElement;
use InvalidArgumentException;
use LogicException;
use Override;
use RuntimeException;
use uiawesome\html\core\attribute\global\HasTitle;
use uiawesome\html\core\element\BaseContainer;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\MetadataBlock;
use uiawesome\html\helper\{Attributes, Enum};
use uiawesome\html\svg\exception\Message;
use uiawesome\html\svg\internal\{
    HasDimensions,
    HasFill,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasStroke,
    HasTransform,
    HasViewBox,
};
use uiawesome\html\svg\tag\SvgBlock;
use uiawesome\html\svg\values\SvgAttribute;
use uiawesome\svg\sanitizer\Sanitizer;

use function assert;
use function dirname;
use function file_get_contents;
use function is_file;
use function is_string;
use function preg_match;

/**
 * Represents the SVG `<svg>` element, with its own content or with the sanitized content of a file.
 *
 * The `title` attribute is rendered as a `<title>` child element, which is how SVG names a graphic.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/svg
 * {@see Sanitizer} for what a file keeps.
 */
final class Svg extends BaseContainer
{
    use HasDimensions;
    use HasFill;
    use HasOpacity;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasStroke;
    use HasTitle;
    use HasTransform;
    use HasViewBox;

    /**
     * Path to the SVG file to render, or an empty string to render the content of the element.
     */
    private string $filePath = '';

    /**
     * Sets the path of the SVG file to render instead of the content of the element.
     *
     * The file is read and sanitized on every render.
     *
     * @param string $value Path to the SVG file.
     *
     * @return static New instance with the updated file path.
     */
    public function filePath(string $value): static
    {
        $new = clone $this;
        $new->filePath = $value;

        return $new;
    }

    /**
     * Returns the attributes without `title`, which is rendered as a child element.
     *
     * @return mixed[] Attributes of the `<svg>` element.
     */
    #[Override]
    public function getAttributes(): array
    {
        $attributes = parent::getAttributes();

        unset($attributes['title']);

        return $attributes;
    }

    /**
     * Returns the content, preceded by a `<title>` element when the `title` attribute is set.
     *
     * @throws InvalidArgumentException if the `title` attribute is not a string.
     *
     * @return string Content of the `<svg>` element.
     */
    #[Override]
    public function getContent(): string
    {
        $title = $this->getTitle();
        $content = parent::getContent();

        if ($title === '') {
            return $content;
        }

        return Html::element(MetadataBlock::TITLE, $title, encode: true) . "\n" . $content;
    }

    /**
     * Returns a new {@see Svg} instance configured to render an icon bundled with the package.
     *
     * Accepts a reference of the form `Collection:name` (for example, `Bootstrap5:globe`). Icons resolve against the
     * path `assets/icons/{Collection}/{name}.svg` shipped with this package. Chain additional fluent methods (width,
     * height, fill, ...) before rendering.
     *
     * @param string $reference Icon reference in the form `Collection:name`. Each segment must match `[A-Za-z0-9_-]+`.
     *
     * @throws InvalidArgumentException if `$reference` does not match the `Collection:name` format, or if the
     * resolved path is not a bundled SVG file.
     *
     * @return self New instance with the resolved SVG file path configured.
     */
    public static function icon(string $reference): self
    {
        return self::tag()->filePath(self::iconPath($reference));
    }

    /**
     * Resolves an icon reference to the absolute file path of the SVG asset shipped with this package.
     *
     * Accepts a reference of the form `Collection:name` (for example, `Bootstrap5:globe`). Useful when the file path is
     * needed without instantiating a {@see Svg} (for example, when configuring `iconFilePath()` on another
     * component).
     *
     * @param string $reference Icon reference in the form `Collection:name`. Each segment must match `[A-Za-z0-9_-]+`;
     * references containing path separators, `..`, or empty segments are rejected to keep the resolved path inside the
     * bundled `assets/icons` directory.
     *
     * @throws InvalidArgumentException if `$reference` does not match the `Collection:name` format, or if the resolved
     * path is not a bundled SVG file.
     *
     * @return string Absolute path to the resolved SVG file.
     */
    public static function iconPath(string $reference): string
    {
        if (preg_match('/^(?<collection>[A-Za-z0-9_-]+):(?<name>[A-Za-z0-9_-]+)$/D', $reference, $matches) !== 1) {
            throw new InvalidArgumentException(
                Message::ICON_REFERENCE_MUST_BE_COLLECTION_NAME->getMessage($reference),
            );
        }

        $path = dirname(__DIR__) . '/assets/icons/' . $matches['collection'] . '/' . $matches['name'] . '.svg';

        if (is_file($path) === false) {
            throw new InvalidArgumentException(
                Message::ICON_REFERENCE_FILE_NOT_FOUND->getMessage($reference),
            );
        }

        return $path;
    }

    /**
     * Sets the `xmlns` attribute, which only an SVG document outside HTML needs.
     *
     * @param string|null $value XML namespace URI, or `null` to unset.
     *
     * @return static New instance with the updated `xmlns` attribute.
     *
     * @see https://www.w3.org/TR/SVG2/struct.html#Namespace
     */
    public function xmlns(string|null $value): static
    {
        return $this->addAttribute(SvgAttribute::XMLNS, $value);
    }

    /**
     * Requires content or a file before rendering a complete element.
     *
     * @throws InvalidArgumentException if both the content and the file path are empty.
     *
     * @return bool Result of the parent hook.
     */
    #[Override]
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
     * Returns the tag enumeration for the `<svg>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<svg>`.
     *
     * {@see SvgBlock} for valid SVG block-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgBlock::SVG;
    }

    /**
     * Renders the sanitized file when a path is set, or the element with its content.
     *
     * @throws RuntimeException if the file cannot be read or the sanitizer rejects it.
     *
     * @return string Rendered `<svg>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->filePath !== ''
            ? $this->renderFile()
            : parent::run();
    }

    /**
     * Returns the opening tag for begin/end rendering.
     *
     * @throws LogicException if a file path is set, because the file already has the content and the closing tag.
     *
     * @return string Opening `<svg>` tag.
     */
    #[Override]
    protected function runBegin(): string
    {
        if ($this->filePath !== '') {
            throw new LogicException(
                Message::FILE_PATH_CANNOT_BEGIN->getMessage(),
            );
        }

        return parent::runBegin();
    }

    /**
     * Returns the text of the `title` attribute, or an empty string when it is not set.
     *
     * @throws InvalidArgumentException if the `title` attribute is not a string.
     */
    private function getTitle(): string
    {
        $title = Enum::normalizeValue($this->attributes['title'] ?? '');

        if (is_string($title) === false) {
            throw new InvalidArgumentException(
                Message::TITLE_ATTRIBUTE_MUST_BE_STRING_OR_NULL->getMessage(),
            );
        }

        return $title;
    }

    /**
     * Returns the document that {@see Sanitizer} rebuilds from the file.
     *
     * Only its static icon subset is kept: elements and attributes outside it, such as `class`, `id`, `style`,
     * `<defs>`, gradients, `<use>` and `<text>`, are discarded. Simple class rules of a root `<style>` element are
     * written as presentation attributes first.
     *
     * @throws RuntimeException if the file cannot be read or the sanitizer rejects the document.
     */
    private function loadFile(): DOMDocument
    {
        $markup = @file_get_contents($this->filePath);

        if ($markup === false) {
            throw new RuntimeException(
                Message::FAILED_TO_READ_FILE->getMessage($this->filePath),
            );
        }

        $sanitized = new Sanitizer()->sanitize($markup);

        if ($sanitized === false) {
            throw new RuntimeException(
                Message::FAILED_TO_SANITIZE_SVG->getMessage($this->filePath),
            );
        }

        // a successful sanitization always serializes the SVG root, so the markup is never empty
        assert($sanitized !== '');

        $document = new DOMDocument();

        $document->loadXML($sanitized, LIBXML_NOBLANKS);

        return $document;
    }

    /**
     * Renders the sanitized file with the title and the attributes of this element.
     */
    private function renderFile(): string
    {
        $document = $this->loadFile();
        $root = $document->documentElement;

        // the sanitizer accepts only documents with a single SVG root
        assert($root instanceof DOMElement);

        $title = $this->getTitle();

        if ($title !== '') {
            $element = $document->createElement('title');

            $element->appendChild($document->createTextNode($title));
            $root->insertBefore($element, $root->firstChild);
        }

        foreach (Attributes::normalizeAttributes($this->getAttributes(), false) as $name => $value) {
            $root->setAttribute($name, is_string($value) ? $value : $name);
        }

        return (string) $document->saveXML($root);
    }
}
