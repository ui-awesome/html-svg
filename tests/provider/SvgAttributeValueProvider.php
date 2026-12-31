<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests\provider;

use uiawesome\html\core\base\BaseTag;
use uiawesome\html\core\Markup;
use uiawesome\html\svg\{
    Circle,
    ClipPath,
    Ellipse,
    Image,
    Line,
    LinearGradient,
    Marker,
    Mask,
    Path,
    Pattern,
    Polygon,
    RadialGradient,
    Rect,
    Stop,
    Svg,
    Text,
    Uses,
};

/**
 * Data provider for {@see \uiawesome\html\svg\tests\SvgAttributeValueTest} test cases.
 */
final class SvgAttributeValueProvider
{
    /**
     * @phpstan-return array<string, array{BaseTag, string, float|int|string, string}>
     */
    public static function invalid(): array
    {
        return self::cases(
            [
                'clipPathUnits empty' => [ClipPath::tag(), 'clipPathUnits', ''],
                'clipPathUnits in lowercase' => [ClipPath::tag(), 'clipPathUnits', 'userspaceonuse'],
                'crossorigin empty' => [Image::tag(), 'crossorigin', ''],
                'crossorigin keyword' => [Image::tag(), 'crossorigin', 'include'],
                'dasharray empty' => [Path::tag(), 'strokeDashArray', ''],
                'dasharray keyword' => [Path::tag(), 'strokeDashArray', 'dashed'],
                'dasharray with a negative length' => [Path::tag(), 'strokeDashArray', '5 -3'],
                'dasharray with an empty group' => [Path::tag(), 'strokeDashArray', '5,,3'],
                'fill opacity text' => [Path::tag(), 'fillOpacity', 'half'],
                'fill rule' => [Path::tag(), 'fillRule', 'odd'],
                'fill rule empty' => [Path::tag(), 'fillRule', ''],
                'fill rule with two CSS-wide keywords' => [Path::tag(), 'fillRule', 'inherit initial'],
                'font size below zero' => [Text::tag(), 'fontSize', -12],
                'font size empty' => [Text::tag(), 'fontSize', ''],
                'font size keyword' => [Text::tag(), 'fontSize', 'huge'],
                'font style' => [Text::tag(), 'fontStyle', 'slanted'],
                'font style empty' => [Text::tag(), 'fontStyle', ''],
                'font style with an angle on italic' => [Text::tag(), 'fontStyle', 'italic 10deg'],
                'gradientUnits in uppercase' => [LinearGradient::tag(), 'gradientUnits', 'USERSPACEONUSE'],
                'height below zero' => [Rect::tag(), 'height', '-10%'],
                'lengthAdjust empty' => [Text::tag(), 'lengthAdjust', ''],
                'lengthAdjust in uppercase' => [Text::tag(), 'lengthAdjust', 'SPACING'],
                'line cap' => [Path::tag(), 'strokeLineCap', 'flat'],
                'line join arcs, removed from SVG 2' => [Path::tag(), 'strokeLineJoin', 'arcs'],
                'line join miter-clip, removed from SVG 2' => [Path::tag(), 'strokeLineJoin', 'miter-clip'],
                'marker height below zero' => [Marker::tag(), 'markerHeight', -3],
                'marker width below zero' => [Marker::tag(), 'markerWidth', '-3px'],
                'markerUnits in lowercase' => [Marker::tag(), 'markerUnits', 'strokewidth'],
                'miter limit below zero' => [Path::tag(), 'strokeMiterlimit', -0.5],
                'miter limit with a unit' => [Path::tag(), 'strokeMiterlimit', '4px'],
                'offset CSS-wide keyword' => [Stop::tag(), 'offset', 'inherit'],
                'offset empty' => [Stop::tag(), 'offset', ''],
                'offset text' => [Stop::tag(), 'offset', 'half'],
                'opacity empty' => [Circle::tag(), 'opacity', ''],
                'opacity text' => [Circle::tag(), 'opacity', 'half'],
                'opacity with a trailing period' => [Circle::tag(), 'opacity', '1.'],
                'opacity with a unit' => [Circle::tag(), 'opacity', '1px'],
                'orient empty' => [Marker::tag(), 'orient', ''],
                'orient keyword' => [Marker::tag(), 'orient', 'diagonal'],
                'orient keyword in uppercase' => [Marker::tag(), 'orient', 'AUTO'],
                'orient unit' => [Marker::tag(), 'orient', '45px'],
                'path length below zero' => [Path::tag(), 'pathLength', -1],
                'path length empty' => [Path::tag(), 'pathLength', ''],
                'path length percentage' => [Path::tag(), 'pathLength', '50%'],
                'pattern width below zero' => [Pattern::tag(), 'width', -1],
                'preserveAspectRatio alignment in lowercase' => [Image::tag(), 'preserveAspectRatio', 'xmidymid'],
                'preserveAspectRatio empty' => [Image::tag(), 'preserveAspectRatio', ''],
                'preserveAspectRatio without alignment' => [Image::tag(), 'preserveAspectRatio', 'slice'],
                'radius below zero' => [Circle::tag(), 'r', -5],
                'radius empty' => [Circle::tag(), 'r', ''],
                'radius fraction below zero' => [Circle::tag(), 'r', '-0.5'],
                'radius keyword' => [Circle::tag(), 'r', 'auto'],
                'radius of a focal circle below zero' => [RadialGradient::tag(), 'fr', '-5%'],
                'radius with a space before the unit' => [Circle::tag(), 'r', '5 px'],
                'rx below zero' => [Rect::tag(), 'rx', -1],
                'ry below zero' => [Ellipse::tag(), 'ry', '-1em'],
                'spreadMethod empty' => [RadialGradient::tag(), 'spreadMethod', ''],
                'spreadMethod in uppercase' => [LinearGradient::tag(), 'spreadMethod', 'PAD'],
                'stop opacity text' => [Stop::tag(), 'stopOpacity', 'half'],
                'stroke opacity text' => [Path::tag(), 'strokeOpacity', 'half'],
                'stroke width below zero' => [Path::tag(), 'strokeWidth', -2],
                'text length below zero' => [Text::tag(), 'textLength', -1],
                'viewBox empty' => [Svg::tag(), 'viewBox', ''],
                'viewBox keyword' => [Svg::tag(), 'viewBox', 'auto'],
                'viewBox with a height below zero' => [Svg::tag(), 'viewBox', '0 0 10 -10'],
                'viewBox with a unit' => [Svg::tag(), 'viewBox', '0 0 10px 10px'],
                'viewBox with a width below zero' => [Svg::tag(), 'viewBox', '0 0 -10 10'],
                'viewBox with an empty item' => [Svg::tag(), 'viewBox', '0,,0 10 10'],
                'viewBox with five numbers' => [Svg::tag(), 'viewBox', '0 0 10 10 10'],
                'viewBox with three numbers' => [Svg::tag(), 'viewBox', '0 0 10'],
                'width below zero' => [Svg::tag(), 'width', -1],
                'width empty' => [Svg::tag(), 'width', ''],
                'width text' => [Svg::tag(), 'width', 'wide'],
            ],
        );
    }

    /**
     * Returns setters that take any text, so an empty string only leaves the attribute out.
     *
     * @phpstan-return array<string, array{BaseTag, string}>
     */
    public static function omitted(): array
    {
        return [
            'cx' => [Circle::tag(), 'cx'],
            'cy' => [Circle::tag(), 'cy'],
            'd' => [Path::tag(), 'd'],
            'dx' => [Text::tag(), 'dx'],
            'dy' => [Text::tag(), 'dy'],
            'fill' => [Path::tag(), 'fill'],
            'fontFamily' => [Text::tag(), 'fontFamily'],
            'fontWeight' => [Text::tag(), 'fontWeight'],
            'fx' => [RadialGradient::tag(), 'fx'],
            'fy' => [RadialGradient::tag(), 'fy'],
            'gradientTransform' => [LinearGradient::tag(), 'gradientTransform'],
            'letterSpacing' => [Text::tag(), 'letterSpacing'],
            'patternTransform' => [Pattern::tag(), 'patternTransform'],
            'points' => [Polygon::tag(), 'points'],
            'refX' => [Marker::tag(), 'refX'],
            'refY' => [Marker::tag(), 'refY'],
            'rotate' => [Text::tag(), 'rotate'],
            'stopColor' => [Stop::tag(), 'stopColor'],
            'stroke' => [Path::tag(), 'stroke'],
            'textDecoration' => [Text::tag(), 'textDecoration'],
            'transform' => [Path::tag(), 'transform'],
            'wordSpacing' => [Text::tag(), 'wordSpacing'],
            'x' => [Rect::tag(), 'x'],
            'x1' => [Line::tag(), 'x1'],
            'x2' => [Line::tag(), 'x2'],
            'xmlns' => [Svg::tag()->content(new Markup('<g/>')), 'xmlns'],
            'y' => [Rect::tag(), 'y'],
            'y1' => [Line::tag(), 'y1'],
            'y2' => [Line::tag(), 'y2'],
        ];
    }

    /**
     * @phpstan-return array<string, array{BaseTag, string, float|int|string, string}>
     */
    public static function valid(): array
    {
        return self::cases(
            [
                'crossorigin' => [Image::tag(), 'crossorigin', 'use-credentials'],
                'dasharray keyword' => [Path::tag(), 'strokeDashArray', 'none'],
                'dasharray mixed separators' => [Path::tag(), 'strokeDashArray', '5,3 2%, 1.5px'],
                'dasharray number' => [Path::tag(), 'strokeDashArray', 5.5],
                'dasharray without separator' => [Path::tag(), 'strokeDashArray', '5.5.5'],
                'dominant baseline CSS-wide keyword' => [Text::tag(), 'dominantBaseline', 'revert-layer'],
                'fill opacity percentage' => [Path::tag(), 'fillOpacity', '50%'],
                'fill rule CSS-wide keyword' => [Path::tag(), 'fillRule', 'inherit'],
                'fill rule in mixed case' => [Path::tag(), 'fillRule', 'EvenOdd'],
                'fill rule variable' => [Path::tag(), 'fillRule', 'var(--rule, evenodd)'],
                'fill rule with whitespace' => [Path::tag(), 'fillRule', "\tevenodd\n"],
                'font size keyword' => [Text::tag(), 'fontSize', 'x-large'],
                'font size relative keyword' => [Text::tag(), 'fontSize', 'smaller'],
                'font size unit' => [Text::tag(), 'fontSize', '1.5em'],
                'font style angle' => [Text::tag(), 'fontStyle', 'oblique 10deg'],
                'font style negative angle without unit' => [Text::tag(), 'fontStyle', 'Oblique -10'],
                'font style slant direction' => [Text::tag(), 'fontStyle', 'left'],
                'font weight fraction' => [Text::tag(), 'fontWeight', 350.5],
                'height fraction' => [Rect::tag(), 'height', 10.5],
                'href empty' => [Uses::tag(), 'href', ''],
                'href of a linear gradient' => [LinearGradient::tag(), 'href', '#base'],
                'href of a radial gradient' => [RadialGradient::tag(), 'href', '#base'],
                'lengthAdjust' => [Text::tag(), 'lengthAdjust', 'spacingAndGlyphs'],
                'line cap in uppercase' => [Path::tag(), 'strokeLineCap', 'ROUND'],
                'line join CSS-wide keyword' => [Path::tag(), 'strokeLineJoin', 'unset'],
                'marker width percentage' => [Marker::tag(), 'markerWidth', '50%'],
                'mask type in title case' => [Mask::tag(), 'maskType', 'Alpha'],
                'miter limit below one' => [Path::tag(), 'strokeMiterlimit', 0.5],
                'miter limit CSS-wide keyword' => [Path::tag(), 'strokeMiterlimit', 'initial'],
                'miter limit zero' => [Path::tag(), 'strokeMiterlimit', 0],
                'offset above one' => [Stop::tag(), 'offset', 2],
                'offset above one hundred percent' => [Stop::tag(), 'offset', '150%'],
                'offset below zero' => [Stop::tag(), 'offset', '-0.5'],
                'opacity above one' => [Circle::tag(), 'opacity', 1.5],
                'opacity below zero' => [Circle::tag(), 'opacity', -1],
                'opacity calculation' => [Circle::tag(), 'opacity', 'calc(1 / 4)'],
                'opacity CSS comment' => [Circle::tag(), 'opacity', '0.5/* half */'],
                'opacity CSS-wide keyword' => [Circle::tag(), 'opacity', 'Inherit'],
                'opacity escape' => [Circle::tag(), 'opacity', '\69nherit'],
                'opacity exponent' => [Circle::tag(), 'opacity', '5e-1'],
                'opacity percentage' => [Circle::tag(), 'opacity', '50%'],
                'opacity small float' => [Circle::tag(), 'opacity', 0.00001],
                'opacity with whitespace' => [Circle::tag(), 'opacity', ' 0.5 '],
                'opacity without leading zero' => [Circle::tag(), 'opacity', '.5'],
                'orient angle' => [Marker::tag(), 'orient', '0.5turn'],
                'orient keyword' => [Marker::tag(), 'orient', 'auto-start-reverse'],
                'orient negative number' => [Marker::tag(), 'orient', -45],
                'orient unit in uppercase' => [Marker::tag(), 'orient', '45DEG'],
                'path length exponent' => [Path::tag(), 'pathLength', '1e3'],
                'path length of a circle' => [Circle::tag(), 'pathLength', 100],
                'path length zero' => [Path::tag(), 'pathLength', 0],
                'preserveAspectRatio none with slice' => [Image::tag(), 'preserveAspectRatio', 'none slice'],
                'preserveAspectRatio with several spaces' => [Image::tag(), 'preserveAspectRatio', 'xMidYMid   meet'],
                'radius calculation' => [Circle::tag(), 'r', 'calc(50% - 1px)'],
                'radius negative zero' => [Circle::tag(), 'r', '-0.0'],
                'radius unit' => [Circle::tag(), 'r', '2Q'],
                'radius with a plus sign' => [Circle::tag(), 'r', '+5'],
                'rx keyword' => [Rect::tag(), 'rx', 'auto'],
                'spreadMethod' => [LinearGradient::tag(), 'spreadMethod', 'pad'],
                'stop opacity percentage' => [Stop::tag(), 'stopOpacity', '150%'],
                'stroke opacity percentage' => [Path::tag(), 'strokeOpacity', '50%'],
                'stroke width fraction' => [Path::tag(), 'strokeWidth', 1.5],
                'text anchor in title case' => [Text::tag(), 'textAnchor', 'Middle'],
                'viewBox exponents' => [Svg::tag(), 'viewBox', '0 0 1e2 1E+2'],
                'viewBox negative origin' => [Svg::tag(), 'viewBox', '-5 -5 10 10'],
                'viewBox with commas' => [Svg::tag(), 'viewBox', '0,0,10,10'],
                'viewBox with mixed separators' => [Svg::tag(), 'viewBox', "0, 0 ,\n10 10"],
                'viewBox with zero size' => [Svg::tag(), 'viewBox', '0 0 0 0'],
                'viewBox without separator before a sign' => [Svg::tag(), 'viewBox', '0-5 10 10'],
                'width fraction' => [Svg::tag(), 'width', 10.5],
                'width keyword' => [Svg::tag(), 'width', 'fit-content'],
                'writing mode in mixed case' => [Text::tag(), 'writingMode', 'Vertical-RL'],
            ],
        );
    }

    /**
     * Adds the attribute name that each setter writes.
     *
     * @phpstan-param array<string, array{BaseTag, string, float|int|string}> $cases
     *
     * @phpstan-return array<string, array{BaseTag, string, float|int|string, string}>
     */
    private static function cases(array $cases): array
    {
        $names = [
            'dominantBaseline' => 'dominant-baseline',
            'fillOpacity' => 'fill-opacity',
            'fillRule' => 'fill-rule',
            'fontFamily' => 'font-family',
            'fontSize' => 'font-size',
            'fontStyle' => 'font-style',
            'fontWeight' => 'font-weight',
            'letterSpacing' => 'letter-spacing',
            'maskType' => 'mask-type',
            'stopColor' => 'stop-color',
            'stopOpacity' => 'stop-opacity',
            'strokeDashArray' => 'stroke-dasharray',
            'strokeLineCap' => 'stroke-linecap',
            'strokeLineJoin' => 'stroke-linejoin',
            'strokeMiterlimit' => 'stroke-miterlimit',
            'strokeOpacity' => 'stroke-opacity',
            'strokeWidth' => 'stroke-width',
            'textAnchor' => 'text-anchor',
            'textDecoration' => 'text-decoration',
            'wordSpacing' => 'word-spacing',
            'writingMode' => 'writing-mode',
        ];

        foreach ($cases as $name => [$tag, $method, $value]) {
            $cases[$name] = [$tag, $method, $value, $names[$method] ?? $method];
        }

        return $cases;
    }
}
