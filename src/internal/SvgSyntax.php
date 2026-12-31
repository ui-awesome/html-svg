<?php

declare(strict_types=1);

namespace uiawesome\html\svg\internal;

use BackedEnum;
use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message as HelperMessage;
use uiawesome\html\svg\values\SvgAttribute;
use UnitEnum;

use function array_column;
use function implode;
use function is_string;
use function preg_match;
use function trim;

/**
 * Represents the grammars of the SVG attribute values that are not a closed list of keywords.
 *
 * Each case is backed by the regular expression of a complete value without surrounding whitespace. The cases of
 * presentation attributes also accept the CSS-wide keywords. A value with a CSS function, escape or comment always
 * passes, because only a CSS parser can check it.
 *
 * @see https://www.w3.org/TR/SVG2/types.html#syntax
 */
enum SvgSyntax: string
{
    /**
     * Optional angle unit.
     */
    private const string ANGLE_UNIT = '(?i:deg|grad|rad|turn)?';
    /**
     * Function, escape or comment in a CSS value.
     */
    private const string COMPUTED = '/[(\\\\]|\/\*/';
    /**
     * Keywords that every CSS property accepts.
     */
    private const string CSS_WIDE = 'inherit|initial|revert(?:-layer)?|unset';
    /**
     * Non-negative number with an optional unit or percent sign.
     */
    private const string DIMENSION = self::NON_NEGATIVE . '(?:%|[a-z]+)?+';
    /**
     * Number that is not below zero. Negative zero is zero.
     */
    private const string NON_NEGATIVE = '(?:\+|-(?=[0.]++(?!\d)))?+' . self::UNSIGNED;
    /**
     * Separator of a list: whitespace, one comma, or nothing before a sign or a period.
     */
    private const string SEPARATOR = '(?:\s*,\s*|\s+|(?=[+.-]))';
    /**
     * Number of any sign.
     */
    private const string SIGNED = '[+-]?+' . self::UNSIGNED;
    /**
     * CSS number without its sign.
     */
    private const string UNSIGNED = '(?:\d++(?:\.\d++)?+|\.\d++)(?:[eE][+-]?\d++)?+';
    /**
     * CSS whitespace.
     */
    private const string WHITESPACE = "\t\n\f\r ";

    /**
     * `stroke-dasharray`: `none` or a list of lengths, percentages and numbers.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#StrokeDashing
     */
    case DASHES = '/^(?:none|'
        . self::DIMENSION
        . '(?:'
        . self::SEPARATOR
        . self::DIMENSION
        . ')*+|'
        . self::CSS_WIDE
        . ')$/Di';

    /**
     * `font-size`: size keyword, or length, percentage or number that is not negative.
     *
     * @see https://www.w3.org/TR/css-fonts-4/#font-size-prop
     */
    case FONT_SIZE = '/^(?:xx-small|x-small|small|medium|large|x{1,3}-large|smaller|larger|math|'
        . self::DIMENSION
        . '|'
        . self::CSS_WIDE
        . ')$/Di';

    /**
     * `font-style`: keyword, with an optional angle after `oblique`.
     *
     * @see https://www.w3.org/TR/css-fonts-4/#font-style-prop
     */
    case FONT_STYLE = '/^(?:normal|italic|left|right|oblique(?:\s+'
        . self::SIGNED
        . self::ANGLE_UNIT
        . ')?|'
        . self::CSS_WIDE
        . ')$/Di';

    /**
     * Radii, widths and lengths: length, percentage or number that is not negative.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#RProperty
     */
    case LENGTH = '/^(?:' . self::DIMENSION . '|' . self::CSS_WIDE . ')$/Di';

    /**
     * `pathLength` and `stroke-miterlimit`: number that is not negative.
     *
     * @see https://www.w3.org/TR/SVG2/paths.html#PathLengthAttribute
     * @see https://www.w3.org/TR/SVG2/painting.html#StrokeMiterlimitProperty
     */
    case NUMBER = '/^(?:' . self::NON_NEGATIVE . '|' . self::CSS_WIDE . ')$/Di';

    /**
     * `offset`: number or percentage. A browser clamps the values out of range.
     *
     * @see https://www.w3.org/TR/SVG2/pservers.html#StopNotes
     */
    case OFFSET = '/^' . self::SIGNED . '%?$/D';

    /**
     * `opacity` and its variants: number or percentage. A value out of range is valid, and a browser clamps it.
     *
     * @see https://www.w3.org/TR/css-color-4/#transparency
     */
    case OPACITY = '/^(?:' . self::SIGNED . '%?|' . self::CSS_WIDE . ')$/Di';

    /**
     * `orient`: keyword, angle, or number of degrees.
     *
     * @see https://www.w3.org/TR/SVG2/painting.html#OrientAttribute
     */
    case ORIENT = '/^(?:auto(?:-start-reverse)?|' . self::SIGNED . self::ANGLE_UNIT . ')$/D';

    /**
     * `preserveAspectRatio`: alignment, optionally followed by `meet` or `slice`.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#PreserveAspectRatioAttribute
     */
    case PRESERVE_ASPECT_RATIO = '/^(?:none|xM(?:in|id|ax)YM(?:in|id|ax))(?:\s+(?:meet|slice))?$/D';

    /**
     * `width`, `height`, `rx` and `ry`: {@see SvgSyntax::LENGTH}, `auto` or a CSS sizing keyword.
     *
     * @see https://www.w3.org/TR/SVG2/geometry.html#Sizing
     */
    case SIZE = '/^(?:auto|stretch|contain|(?:min|max|fit)-content|' . self::DIMENSION . '|' . self::CSS_WIDE . ')$/Di';

    /**
     * `viewBox`: four numbers, with a width and a height that are not negative.
     *
     * @see https://www.w3.org/TR/SVG2/coords.html#ViewBoxAttribute
     */
    case VIEW_BOX = '/^(?:'
        . self::SIGNED
        . self::SEPARATOR
        . '){2}'
        . self::NON_NEGATIVE
        . self::SEPARATOR
        . self::NON_NEGATIVE
        . '$/D';

    /**
     * Validates a keyword of an attribute that is not a CSS property.
     *
     * Compares the letter case, because browsers ignore any other spelling of these keywords.
     *
     * @param string|UnitEnum|null $value Value to validate. `null` passes.
     * @param string $keywords Backed enum class whose backing values are the keywords.
     * @param SvgAttribute $attribute Attribute name for error reporting.
     *
     * @phpstan-param class-string<BackedEnum> $keywords
     *
     * @throws InvalidArgumentException If the value is not one of the keywords.
     */
    public static function exactKeyword(string|UnitEnum|null $value, string $keywords, SvgAttribute $attribute): void
    {
        $text = $value === null ? null : Enum::normalizeStringValue($value);

        if ($text !== null && $keywords::tryFrom($text) === null) {
            throw new InvalidArgumentException(
                HelperMessage::VALUE_NOT_IN_LIST->getMessage(
                    $text,
                    $attribute->value,
                    implode("', '", array_column($keywords::cases(), 'value')),
                ),
            );
        }
    }

    /**
     * Validates a keyword of a presentation attribute.
     *
     * Accepts the keywords in any letter case and the values that every CSS property accepts.
     *
     * @param string|UnitEnum|null $value Value to validate. `null` passes.
     * @param string $keywords Backed enum class whose backing values are the keywords, in lowercase.
     * @param SvgAttribute $attribute Attribute name for error reporting.
     *
     * @phpstan-param class-string<BackedEnum> $keywords
     *
     * @throws InvalidArgumentException If the value is not valid.
     */
    public static function keyword(string|UnitEnum|null $value, string $keywords, SvgAttribute $attribute): void
    {
        if (is_string($value)) {
            $value = trim($value, self::WHITESPACE);

            if (
                preg_match('/^(?:' . self::CSS_WIDE . ')$/Di', $value) === 1
                || preg_match(self::COMPUTED, $value) === 1
            ) {
                return;
            }
        }

        AttributeValidator::keyword($value, $keywords, $attribute);
    }

    /**
     * Validates that a value matches this grammar.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Value to validate. `null` passes.
     * @param SvgAttribute $attribute Attribute name for error reporting.
     *
     * @throws InvalidArgumentException If the value is not valid.
     */
    public function validate(float|int|string|Stringable|UnitEnum|null $value, SvgAttribute $attribute): void
    {
        if ($value === null) {
            return;
        }

        $text = trim(Enum::normalizeStringValue($value), self::WHITESPACE);

        if (preg_match($this->value, $text) === 1 || preg_match(self::COMPUTED, $text) === 1) {
            return;
        }

        throw new InvalidArgumentException(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage($text, $attribute->value, $this->expected()),
        );
    }

    /**
     * Returns the description of a valid value for error messages.
     */
    private function expected(): string
    {
        return match ($this) {
            self::DASHES => 'none, or non-negative lengths, percentages or numbers',
            self::FONT_SIZE => 'font size keyword, or non-negative length, percentage or number',
            self::FONT_STYLE => 'normal, italic, left, right, or oblique with an optional angle',
            self::LENGTH => 'non-negative length, percentage or number',
            self::NUMBER => 'non-negative number',
            self::OFFSET, self::OPACITY => 'number or percentage',
            self::ORIENT => 'auto, auto-start-reverse, angle or number',
            self::PRESERVE_ASPECT_RATIO => 'none or an alignment such as xMidYMid, with an optional meet or slice',
            self::SIZE => 'auto, sizing keyword, or non-negative length, percentage or number',
            self::VIEW_BOX => 'four numbers, with a non-negative width and height',
        };
    }
}
