---
name: ui-awesome-html-svg
description: Compose immutable SVG markup, load sanitized SVG files and resolve bundled icons with ui-awesome/html-svg in PHP applications. Use when generating or testing SVG output with this package; do not use for raster images, CSS or JavaScript icon libraries, frontend asset pipelines or unrelated Yii widgets.
license: BSD-3-Clause
---

# Work with SVG composition and file loading

## Resolve the actual package

Inspect the installed package path, reference and PHP constraint before choosing an API. Compare Composer installed
metadata, the lockfile and actual source; modified/path repositories may differ from a published revision. A skill
installation does not install runtime dependencies.

Start with `src/Svg.php` and only the related source, tests and guide needed for the task. Element classes live in
`uiawesome\html\svg` and enums in `uiawesome\html\svg\values`; shared setters come from `ui-awesome/html-core`. Guides
may be excluded from Composer archives: use the installed source or matching-revision repository documentation, not an
assumed latest API.

## Package-specific workflow

- Compose `Svg` with typed children such as `Path`, `Circle`, `Defs` and gradients. Inspect each setter and enum before
  using coordinates or style values.
- For `filePath()` inspect how `Svg` loads the file, DOM parsing and the installed `ui-awesome/svg-sanitizer`
  dependency. Use authorized local files only. Do not treat arbitrary paths, external resources or sanitizer success as
  blanket trust.
- For bundled icons use `Svg::icon('Collection:name')` to render and `Svg::iconPath('Collection:name')` when another
  component needs only the file path. Inspect `assets/icons/` for the available collections and names.
- Keep text titles encoded and preserve accessibility attributes. Elements and `Markup` in `content()` are different
  from sanitized file loading; do not claim all children are sanitized.

## Intended contracts

These behaviors are deliberate; do not "fix" them:

- Setters return a new instance; the original object is unchanged.
- `title()` renders an encoded `<title>` child element, inserted first in loaded files, never a `title` attribute.
- Attributes configured on the instance replace the same attributes of a file loaded through `filePath()`.
- `content()` encodes strings and renders elements and `Markup` as given, without sanitizing them; only `filePath()`
  content passes the sanitizer.
- `filePath()` keeps only the static icon subset of `ui-awesome/svg-sanitizer`: `class`, `id`, `style`, `defs`,
  gradients, `use` and `text` are dropped. Set classes and sizes through the builder, which applies them afterwards.
- Simple class rules in a root `<style>` element of a loaded file, such as `.st0{fill:red}`, become presentation
  attributes on the elements that carry the class before the stylesheet and the class names are dropped.
- Empty SVG primitives such as `<circle r="5"/>` render as self-closing XML elements.
- Rendering `Svg` without content and without `filePath()` throws `InvalidArgumentException`; an unreadable file or
  content the sanitizer rejects, including non-SVG input, throws `RuntimeException`.
- Icon references must match `Collection:name` with `[A-Za-z0-9_-]+` segments; other formats, path separators, `..` and
  missing icons throw `InvalidArgumentException`.
- `begin()` after `filePath()` throws `LogicException`, because a file is already a complete element.
- Setters accept what SVG 2 and its CSS modules define and throw `InvalidArgumentException` for the rest. Opacity values
  and `offset` out of range are valid, because browsers clamp them; negative sizes and radii are not.
- Elements have only the core attributes of SVG 2 besides their own. `hidden()`, `dir()`, `accesskey()` and the other
  HTML-only setters do not exist, and `title()` exists only on `Svg`.
- `null` removes an attribute, and so does an empty string in a setter that takes any value, such as `fill('')` or
  `d('')`. `href('')` renders `href=""`, a reference to the document itself. A setter that checks a size, a number or a
  keyword rejects an empty string.
- Presentation attributes accept keywords in any letter case, CSS-wide keywords and CSS functions. Other attributes need
  the exact keyword, such as `userSpaceOnUse`, because browsers ignore any other spelling.

## Verify the result

Run the code you wrote against the inspected package and its actual dependencies, with explicit failures rather than PHP
`assert()`, which may be disabled. When the task asks for tests or changes file loading, cover a valid SVG, malformed or
non-SVG input and title text containing markup, and check viewBox, size, namespace and loaded-attribute precedence at
the current revision. Preserve supported PHP versions and report missing runtime/tooling rather than changing
constraints to manufacture a pass. Browser layout and external assets need separate visual checks; report browser
rendering as unchecked unless it was exercised. Do not install dependencies or modify unrelated files without an
authorized task.
