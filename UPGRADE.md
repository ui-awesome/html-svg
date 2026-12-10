# Upgrade Guide

## 0.8.0

### SVG file sanitizer

`filePath()` content, including bundled icons, is now rebuilt by `ui-awesome/svg-sanitizer` instead of
`enshrined/svg-sanitize`, which is no longer installed with this package. Require `enshrined/svg-sanitize` in your
application if you use it directly.

The new sanitizer keeps a static icon subset: `svg`, `g`, `path`, `rect`, `circle`, `ellipse`, `line`, `polyline`,
`polygon`, `title` and `desc` with validated geometry, viewport, paint, stroke, opacity and transform attributes, plus
`role`, `aria-hidden`, `aria-label` and `focusable` on the root. Files that used to render can now lose content or be
rejected:

- `class`, `id`, `style`, event attributes and paint values other than `none`, `currentColor`, hex colors and the listed
  color keywords are removed, for example `fill="url(#gradient)"`.
- `defs`, gradients, patterns, masks, clip paths, markers, `symbol`, `use`, `text`, `image`, `foreignObject`, scripts
  and their subtrees are removed.
- A root without the SVG namespace, a DTD or `DOCTYPE`, an encoding other than UTF-8, a file over 256 KiB and a document
  over the element, depth or attribute limits throw `RuntimeException` with the `Message::FAILED_TO_SANITIZE_SVG`
  message, as other rejected files already did.

A root written with a namespace prefix, such as `<s:svg xmlns:s="http://www.w3.org/2000/svg">`, is now accepted and
rendered without the prefix.

Set the classes and sizes a file can no longer carry through the builder; instance attributes are added after
sanitization:

```php
use UIAwesome\Html\Svg\Svg;

// icon.svg: <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">...</svg>

// Before: <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">...</svg>
echo Svg::tag()->filePath(__DIR__ . '/icon.svg')->render();

// After: <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">...</svg>
echo Svg::tag()->filePath(__DIR__ . '/icon.svg')->class('w-5 h-5')->render();
```

Alternatively, give the file explicit `width` and `height` attributes. Build artwork that needs gradients, reusable
symbols or text with the element classes passed to `html()`, which is not sanitized:

```php
use UIAwesome\Html\Svg\{Circle, Defs, LinearGradient, Stop, Svg};

echo Svg::tag()
    ->viewBox('0 0 16 16')
    ->html(
        Defs::tag()->html(LinearGradient::tag()->id('accent')->html(Stop::tag()->offset('0')->stopColor('red'))),
        Circle::tag()->cx(8)->cy(8)->r(4)->fill('url(#accent)'),
    )
    ->render();
```

### Bundled Flowbite icons

The `Flowbite` icon collection was removed. `Svg::icon('Flowbite:...')` and `Svg::iconPath('Flowbite:...')` now throw
`InvalidArgumentException` with the `Message::ICON_REFERENCE_FILE_NOT_FOUND` message. Keep a copy of the icon in your
application and load it with `filePath()`, or use the remaining `Bootstrap5` collection: its `globe`, `moon` and `sun`
glyphs are the former Flowbite glyphs without their root class.

```php
use UIAwesome\Html\Svg\Svg;

// Before
echo Svg::icon('Flowbite:globe')->render();
echo Svg::icon('Flowbite:toggle')->render();

// After
echo Svg::icon('Bootstrap5:globe')->class('w-6 h-6')->render();
echo Svg::tag()->filePath(__DIR__ . '/icons/toggle.svg')->width(20)->height(20)->render();
```

The removed files carried these root classes. A copied file loses them when rendered, so apply them through the builder
or replace the size classes with `width` and `height` attributes of the listed size:

| Icon                 | Former root class                       | Size (px) |
| -------------------- | --------------------------------------- | --------: |
| `chevron-down`       | `w-2.5 h-2.5 ms-3`                      |        10 |
| `chevron-right`      | `w-3 h-3 text-gray-400 mx-1`            |        12 |
| `circle-close`       | `w-3 h-3`                               |        12 |
| `circle-exclamation` | `flex-shrink-0 w-4 h-4`                 |        16 |
| `dropdown-down`      | `w-2.5 h-2.5 ms-2.5`                    |        10 |
| `globe`              | `w-6 h-6`                               |        24 |
| `home`               | `w-3 h-3 me-2.5`                        |        12 |
| `info`               | `flex-shrink-0 inline w-4 h-4 mr-3`     |        16 |
| `moon`               | `w-6 h-6 text-gray-800 dark:text-white` |        24 |
| `sun`                | `w-6 h-6 text-gray-800 dark:text-white` |        24 |
| `toggle`             | `w-5 h-5`                               |        20 |

### Image decoding and fetch priority values

`UIAwesome\Html\Svg\Values\Decoding` and `UIAwesome\Html\Svg\Values\Fetchpriority` were removed. `Image::decoding()` and
`Image::fetchpriority()` now come from the `HasDecoding` and `HasFetchpriority` traits of `ui-awesome/html-attribute`
`^0.8.3` and validate against its enums, which have the same cases and values. Accepted values, rendered output and
exception messages are unchanged. Replace the imports:

```php
// Before
use UIAwesome\Html\Svg\Values\{Decoding, Fetchpriority};

// After
use UIAwesome\Html\Attribute\Values\{Decoding, Fetchpriority};
```

## 0.7.0

### Tag configuration

`html-core` 0.9 rejects numeric keys and keys that match no method or property in `tag()` definitions, class
`loadDefault()` definitions, and `SimpleFactory::configure()`. These keys were previously ignored; they now raise
`UIAwesome\Html\Core\Exception\ConfigException`. Remove unknown keys or replace them with valid configuration keys:

```php
use UIAwesome\Html\Svg\Circle;

$circle = Circle::tag(['r' => 5]);
```

Applications that explicitly require `ui-awesome/html-core:^0.8` must also update that constraint to allow `^0.9`.

### Content method signatures

The inherited `content()` and `html()` methods accept `UnitEnum` as well as `string` and `Stringable`. Custom `BaseSvg`
subclasses that override these methods must accept the expanded parameter types, or PHP can reject the class as
incompatible. Keep existing method bodies and return types. For example:

```php
use UIAwesome\Html\Svg\Base\BaseSvg;

abstract class CustomSvg extends BaseSvg
{
    public function content(string|\Stringable|\UnitEnum ...$values): static
    {
        return parent::content(...$values);
    }

    public function html(string|\Stringable|\UnitEnum ...$values): static
    {
        return parent::html(...$values);
    }
}
```

SVG 0.6.1 already allowed `html-mixin` and `html-contracts` versions with these signatures, so this incompatibility may
already affect installations on 0.6.1. Version 0.7.0 requires versions that include both expanded signatures.

### SVG output

Empty SVG primitives now render as self-closing XML elements. For example, `Circle::tag()->r(5)->render()` changes from
`<circle r="5">` to `<circle r="5"/>`. Update exact string comparisons and snapshots accordingly. Boolean attributes on
these primitives now have explicit values, such as `hidden="hidden"`.

The `html-core` 0.9 block renderer no longer collapses consecutive line breaks in rendered output. For example,
`Text::tag()->content("a\n\nb")` preserves both line breaks. Update exact output comparisons if they relied on the
previous normalization.

SVG titles now preserve special characters as text: `title('A & B <b>')` renders encoded title content rather than
interpreting it as markup. Pass the original text and update output comparisons that relied on the earlier behavior.

### File loading and exception messages

`filePath()` stores the path; rendering or converting to a string loads and sanitizes the file and rejects non-SVG input
with `RuntimeException`. SVG 0.6.1 could already reject the same input when resolved with `svg-sanitize` 1.1.1; with
1.0.0, the tested non-SVG input returned an empty string. Handle the exception around rendering or conversion rather
than relying on an empty result.

Some backed values in `UIAwesome\Html\Svg\Exception\Message` and the corresponding exception messages now use single
quotes instead of backticks. Update code that matches those exact strings or calls `Message::from()` with old values;
prefer exception types or enum cases where appropriate.

## 0.5.0

### SVG block base class

`UIAwesome\Html\Svg\Base\BaseSvgBlockTag` was removed. Custom block-level SVG elements must extend
`UIAwesome\Html\Core\Element\BaseBlock`:

```php
final class CustomBlockElement extends BaseBlock
{
}
```

Block-level SVG elements now inherit `ContentInterface`, `AttributesInterface`, `BlockInterface`, and the core global
attribute methods from `BaseBlock`.

### Scoped configuration

Global defaults and provider methods were removed from the core package. Pass per-instance defaults to `tag()`:

```php
echo Defs::tag(['class' => 'default-class'])
    ->content('value')
    ->render();
```

Apply application configuration before fluent setters that must remain local overrides:

```php
echo Defs::tag()
    ->config($config, new ComponentContext('defs'))
    ->class('local-class')
    ->render();
```

## 0.4.0

### SVG attribute traits

Traits under `UIAwesome\Html\Svg\Attribute\*` were removed. Package elements expose their supported attribute methods
directly. Custom SVG elements must define the required setters and delegate to `addAttribute()` with the corresponding
`SvgAttribute` case.

```php
public function fill(string|null $value): static
{
    return $this->addAttribute(SvgAttribute::FILL, $value);
}
```
