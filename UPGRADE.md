# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.9.0

### Every project (0.9.0)

1. Upgrade PHP to `8.4` or later. A project on PHP `8.3` stays on `0.8.1`.

2. Update the package. `ui-awesome/html-attribute`, `ui-awesome/html-contracts`, `ui-awesome/html-interop` and
   `ui-awesome/html-mixin` are now part of `ui-awesome/html-core`, so remove them from `composer.json` first:

   ```bash
   composer remove --no-update ui-awesome/html-attribute ui-awesome/html-contracts ui-awesome/html-interop ui-awesome/html-mixin
   composer require ui-awesome/html-svg:^0.9
   ```

   If `composer.json` lists `ui-awesome/html-core`, `ui-awesome/html-helper` or `ui-awesome/svg-sanitizer`, add
   `ui-awesome/html-core:^0.10`, `ui-awesome/html-helper:^0.9` or `ui-awesome/svg-sanitizer:^0.3` to the second command.

3. Rename the namespaces in the imports of the project, here in `src` and `tests`. Class names did not change.

   ```bash
   find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Svg\\(Exception|Tag|Values)\b/uiawesome\\html\\svg\\\L$1/g; s/UIAwesome\\Html\\Svg\b/uiawesome\\html\\svg/g' {} +
   ```

   | Before                           | After                            |
   | -------------------------------- | -------------------------------- |
   | `UIAwesome\Html\Svg\*`           | `uiawesome\html\svg\*`           |
   | `UIAwesome\Html\Svg\Exception\*` | `uiawesome\html\svg\exception\*` |
   | `UIAwesome\Html\Svg\Tag\*`       | `uiawesome\html\svg\tag\*`       |
   | `UIAwesome\Html\Svg\Values\*`    | `uiawesome\html\svg\values\*`    |

   A namespace inside the braces of a grouped import is not renamed, as in `UIAwesome\Html\Svg\{Svg, Values\Orient}`.
   Rename it by hand: `uiawesome\html\svg\{Svg, values\Orient}`.

4. Apply the [HTML Core `0.10.0` guide](https://github.com/ui-awesome/html-core/blob/main/UPGRADE.md#0100). It covers
   `html()`, `tag()` with an array, `config()` and the values of the global attributes.

### Only if the project does one of these (0.9.0)

- **Calls `accesskey()`, `contentEditable()`, `dir()`, `draggable()`, `hidden()`, `itemId()`, `itemProp()`, `itemRef()`,
  `itemScope()`, `itemType()`, `spellcheck()` or `translate()` on an SVG element, or `title()` on any element except
  `Svg`.** They were removed. Hide an element with `style('display: none')` or a class, set the text direction with
  `style('direction: rtl')`, and name a shape by wrapping it in `G`:
  `G::tag()->content(new Markup('<title>Name</title>'), $shape)`, with `uiawesome\html\core\Markup`, because `content()`
  encodes a string.
- **Type-hints `BaseBlock` or `BaseVoid` for an SVG element.** Use `uiawesome\html\core\element\BaseContainer` for an
  element with content, or `uiawesome\html\core\base\BaseTag` for any element.
- **Extends or type-hints `Base\BaseSvg`.** Use `Svg`. It is final.
- **Uses one of these enum cases.** They were removed:

  | Before                                                                                                            | After                                                                      |
  | ----------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
  | `StrokeLineJoin::ARCS`, `StrokeLineJoin::MITER_CLIP`                                                              | `StrokeLineJoin::MITER`                                                    |
  | `SvgAttribute::DECODING`                                                                                          | `uiawesome\html\core\attribute\values\ElementAttribute::DECODING`          |
  | `SvgAttribute::FETCHPRIORITY`                                                                                     | `uiawesome\html\core\attribute\values\Attribute::FETCHPRIORITY`            |
  | `SvgAttribute::TITLE`                                                                                             | `uiawesome\html\core\attribute\values\GlobalAttribute::TITLE`              |
  | `Message`: `VALUE_MUST_BE_GTE_ONE_OR_NULL`, `VALUE_MUST_BE_POSITIVE_NUMBER_OR_NULL`, `VALUE_OUT_OF_RANGE_OR_NULL` | `uiawesome\html\core\attribute\exception\Message::ATTRIBUTE_INVALID_VALUE` |

- **Sets a negative width, height, radius, length, dash or font size, or an invalid `orient()` or `viewBox()`.** It
  throws `InvalidArgumentException`. `viewBox()` takes four numbers, such as `0 0 24 24`.
- **Passes an empty string to a setter of a size, a number or a keyword**, such as `r()` or `fillRule()`. It throws
  `InvalidArgumentException`. Pass `null` for no attribute, also to `href()`, where an empty string renders `href=""`.
- **Calls `begin()` after `filePath()`.** It throws `LogicException`. Call `render()`.
- **Paints with the builder an icon whose file has a `<style>` element.** The colors of its class rules now stay, and
  they win over `fill()` on the root. Remove the `<style>` element from the file:

  ```php
  // icon.svg: <svg xmlns="http://www.w3.org/2000/svg"><style>.a{fill:red}</style><path class="a" d="M1 2L3 4"/></svg>
  echo Svg::tag()->filePath(__DIR__ . '/icon.svg')->fill('currentColor')->render();

  // before
  // <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"><path d="M1 2L3 4"/></svg>

  // after
  // <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"><path d="M1 2L3 4" fill="red"/></svg>
  ```

- **Uses `ui-awesome/svg-sanitizer` directly.** Apply its
  [upgrade guide](https://github.com/ui-awesome/svg-sanitizer/blob/main/UPGRADE.md#030).

## 0.8.0

### Only if the project does one of these (0.8.0)

- **Loads its own files with `filePath()`.** Review how they render. Only `svg`, `g`, `path`, `rect`, `circle`,
  `ellipse`, `line`, `polyline`, `polygon`, `title` and `desc` stay, without `class`, `id`, `style`, event attributes or
  a paint such as `url(#gradient)`. A file without the SVG namespace, with a `DOCTYPE`, not in UTF-8 or over 256 KiB
  throws `RuntimeException`.
  - Set the classes and the size with the builder:

    ```php
    // before
    echo Svg::tag()->filePath(__DIR__ . '/icon.svg')->render();

    // after
    echo Svg::tag()->filePath(__DIR__ . '/icon.svg')->class('w-5 h-5')->render();
    ```

  - Build artwork with gradients, symbols or text from the elements, passed to `html()`:

    ```php
    echo Svg::tag()
        ->viewBox('0 0 16 16')
        ->html(
            Defs::tag()->html(LinearGradient::tag()->id('accent')->html(Stop::tag()->offset('0')->stopColor('red'))),
            Circle::tag()->cx(8)->cy(8)->r(4)->fill('url(#accent)'),
        )
        ->render();
    ```

- **Uses the `Flowbite` icons.** They were removed. Use `Bootstrap5:globe`, `Bootstrap5:moon` and `Bootstrap5:sun` for
  those three. Copy any other icon from `0.7.0` to your project, load it with `filePath()`, and set the classes of its
  root with `class()`:

  ```php
  // before
  echo Svg::icon('Flowbite:globe')->render();
  echo Svg::icon('Flowbite:toggle')->render();

  // after
  echo Svg::icon('Bootstrap5:globe')->class('w-6 h-6')->render();
  echo Svg::tag()->filePath(__DIR__ . '/icons/toggle.svg')->class('w-5 h-5')->render();
  ```

- **Imports `Decoding` or `Fetchpriority` from `UIAwesome\Html\Svg\Values`.** Import them from
  `UIAwesome\Html\Attribute\Values`.
- **Uses `enshrined/svg-sanitize` directly.** Add it to your `composer.json`; this package no longer installs it.

## 0.7.0

### Only if the project does one of these (0.7.0)

- **Requires `ui-awesome/html-core` directly.** Update its constraint to `^0.9`.
- **Configures a tag with an array, in `tag()`, `loadDefault()` or `SimpleFactory::configure()`.** Remove the numeric
  keys and the keys that match no public method or property. They throw `UIAwesome\Html\Core\Exception\ConfigException`.
- **Extends `Base\BaseSvg` and overrides `content()` or `html()`.** Accept `UnitEnum` too:

  ```php
  public function content(string|Stringable|UnitEnum ...$values): static;

  public function html(string|Stringable|UnitEnum ...$values): static;
  ```

- **Compares rendered SVG in tests.** Empty elements are self-closing, `<circle r="5"/>` instead of `<circle r="5">`,
  their boolean attributes have a value, such as `hidden="hidden"`, and consecutive line breaks stay.
- **Passes markup or encoded text to `title()`.** Pass plain text. It is encoded.
- **Catches the exceptions of `filePath()`, or checks for an empty result.** Catch `RuntimeException` around `render()`.
- **Compares exception texts or calls `Message::from()`.** The texts use single quotes instead of backticks. Compare the
  exception type or the enum case.

## 0.5.0

### Only if the project does one of these (0.5.0)

- **Extends `UIAwesome\Html\Svg\Base\BaseSvgBlockTag`.** Extend `UIAwesome\Html\Core\Element\BaseBlock`.
- **Uses the global defaults of `SimpleFactory` or the default and theme providers.** Pass the defaults to `tag()`, or
  apply a `Config` before the setters that must win over it:

  ```php
  echo Defs::tag(['class' => 'default-class'])->content('value')->render();

  echo Defs::tag()->config($config, new ComponentContext('defs'))->class('local-class')->render();
  ```

## 0.4.0

### Every project (0.4.0)

1. Upgrade PHP to `8.3` or later, then update the package:

   ```bash
   composer require ui-awesome/html-svg:^0.4
   ```

### Only if the project does one of these (0.4.0)

- **Uses the traits of `UIAwesome\Html\Svg\Attribute` in its own elements.** They were removed. Declare the setters:

  ```php
  public function fill(string|null $value): static
  {
      return $this->addAttribute(SvgAttribute::FILL, $value);
  }
  ```
