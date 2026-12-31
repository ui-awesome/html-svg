<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/ui-awesome/html-svg" target="_blank">
        <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    </a>
    <h1 align="center">Html SVG</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/html-svg/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-svg/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/html-svg" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/html-svg.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html-svg/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Fhtml-svg%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/html-svg/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/html-svg/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>A robust, fluent, and immutable PHP library for generating and manipulating SVG elements.</strong><br>
    <em>Secure file loading, accessibility-first design, and standards-compliant rendering.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/html-svg/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/html-svg/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

## Quick start

### Installation

Install the package with Composer:

```bash
composer require ui-awesome/html-svg:^0.9
```

The package requires PHP `8.4` or later with the `dom` and `libxml` extensions.

### Usage

A storage dashboard: a usage ring drawn in code, a logo that a designer exported to a file, and a bundled icon for the
theme switcher.

```php
use uiawesome\html\svg\{Circle, Defs, LinearGradient, Stop, Svg};

// Builder content is trusted markup: it is rendered as written and never sanitized.
$gradient = LinearGradient::tag()
    ->id('usage')
    ->x1('0%')
    ->x2('100%')
    ->content(
        Stop::tag()
            ->offset('0%')
            ->stopColor('#16a34a'),
        Stop::tag()
            ->offset('100%')
            ->stopColor('#22c55e'),
    );

// Every setter returns a new instance, so one base circle yields both the track and the bar.
$ring = Circle::tag()->cx(60)->cy(60)->r(46)->fill('none')->strokeWidth(8);

echo Svg::tag()
    ->viewBox('0 0 120 120')
    ->width(120)
    ->height(120)
    // title() renders an encoded <title> child for assistive technology, never a title attribute.
    ->title('Storage: 72% used <of 50 GB>')
    ->content(
        Defs::tag()->content($gradient),
        $ring->stroke('#e5e7eb'),
        $ring
            ->stroke('url(#usage)')
            ->strokeDashArray('208 289')
            ->strokeLineCap('round'),
    )
    ->render();
```

```html
<svg width="120" height="120" viewBox="0 0 120 120">
<title>
Storage: 72% used &lt;of 50 GB&gt;
</title>
<defs>
<linearGradient id="usage" x1="0%" x2="100%">
<stop offset="0%" stop-color="#16a34a"/><stop offset="100%" stop-color="#22c55e"/>
</linearGradient>
</defs><circle cx="60" cy="60" r="46" fill="none" stroke-width="8" stroke="#e5e7eb"/><circle cx="60" cy="60" r="46" fill="none" stroke-width="8" stroke="url(#usage)" stroke-dasharray="208 289" stroke-linecap="round"/>
</svg>
```

Files and bundled icons go through the sanitizer; what it drops is set again on the builder:

```php
use uiawesome\html\svg\Svg;

// logo.svg carries class="export", an onload handler and a <script>. filePath() keeps the path
// and drops the rest; the class and title set here are applied after sanitization.
echo Svg::tag()
    ->filePath(__DIR__ . '/logo.svg')
    ->class('h-8 w-8')
    ->title('Harbor map')
    ->render();
// <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8"><title>Harbor map</title><path fill="currentColor" d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z"/></svg>

// A bundled icon by its Collection:name reference, sized and painted through the builder.
echo Svg::icon('Bootstrap5:moon')
    ->width(20)
    ->height(20)
    ->fill('currentColor')->render();

// Only the resolved path, for a component that loads the file itself.
$themeSwitcher->iconFilePath(Svg::iconPath('Bootstrap5:moon'));

// A file the sanitizer rejects, such as one with a DTD, throws RuntimeException.
Svg::tag()->filePath(__DIR__ . '/with-doctype.svg')->render();

// A reference that resolves to no bundled file throws InvalidArgumentException.
Svg::icon('Flowbite:moon');
```

`filePath()` content, including bundled icons, is rebuilt by
[`ui-awesome/svg-sanitizer`](https://github.com/ui-awesome/svg-sanitizer) under a static icon policy:

- The file must be UTF-8 XML 1.0 of at most 256 KiB with a single `svg` root in the SVG namespace. A DTD, another
  encoding, malformed XML or a document limit violation throws a `RuntimeException`.
- `svg`, `g`, `path`, `rect`, `circle`, `ellipse`, `line`, `polyline`, `polygon`, `title` and `desc` are kept with
  validated geometry, `viewBox`, `width`, `height`, fill, stroke, opacity and transform attributes. Paint accepts
  `none`, `currentColor`, hex colors and a short list of color keywords. The root also keeps `role`, `aria-hidden`,
  `aria-label` and `focusable`.
- Simple class rules in a `<style>` element of the root, such as `.st0{fill:#40b3d8}`, are written as paint, stroke and
  opacity attributes on the elements that carry the class. The stylesheet and the class names are then discarded.
- Everything else is discarded, including `class`, `id`, `style`, event attributes, `defs`, gradients, `use`, `text` and
  images.

Attributes and the title set on the `Svg` instance are added after sanitization, so set the classes and sizes a file
cannot keep through the builder, for example `->class('w-5 h-5')`.

For artwork outside this subset, compose it with the typed element classes (`Defs`, `LinearGradient`, `Uses`, `Text` and
the others) passed to `content()`, or pass trusted markup in a `uiawesome\html\core\Markup`. `content()` encodes strings
as text, and neither elements nor `Markup` are sanitized.

`Markup` takes trusted markup only. Load an SVG that a user uploaded with `filePath()`, and purify HTML that a user
wrote before placing it in a `ForeignObject`, for example with
[`ui-awesome/html-purifier`](https://github.com/ui-awesome/html-purifier), which is installed separately:

```php
use uiawesome\html\core\Markup;
use uiawesome\html\purifier\Purifier;
use uiawesome\html\svg\ForeignObject;

$note = new Purifier()->purify($comment);
echo ForeignObject::tag()->width(240)->height(80)->content(new Markup($note))->render();
```

Icon references must match `Collection:name` where each segment is `[A-Za-z0-9_-]+`; other formats, path separators and
`..` also throw `InvalidArgumentException`. The package bundles the `Bootstrap5` collection (`globe`, `moon` and `sun`);
load any other icon with `filePath()`. Rendering an `Svg` with neither content nor `filePath()` throws
`InvalidArgumentException`. A file is a complete element, so `begin()` after `filePath()` throws `LogicException`.

Elements have the attributes that SVG 2 defines for all of them: `id`, `class`, `style`, `lang`, `tabindex`,
`autofocus`, `data-*`, ARIA and event handlers. HTML-only setters, such as `hidden()` or `dir()`, do not exist here.

Setters check values against [SVG 2](https://www.w3.org/TR/SVG2/) and the CSS modules it uses, and throw
`InvalidArgumentException` for an invalid one:

```php
use uiawesome\html\svg\Circle;

echo Circle::tag()->r('calc(50% - 1px)')->opacity('50%')->fillRule('inherit')->render();
// <circle r="calc(50% - 1px)" opacity="50%" fill-rule="inherit"/>

Circle::tag()->r(-5); // Invalid value '-5' for attribute 'r'. Expected: 'non-negative length, percentage or number'.
```

- Widths, heights, radii, `stroke-width`, `stroke-dasharray`, `textLength`, `font-size` and the size of a marker cannot
  be negative.
- `null` removes an attribute, and so does an empty string in a setter that takes any value, such as `fill('')` or
  `d('')`. `href('')` renders `href=""`, a reference to the document itself. A setter that checks a size, a number or a
  keyword rejects an empty string.
- Presentation attributes accept their keywords in any letter case and the CSS-wide keywords, such as `inherit`. The
  other attributes need the exact keyword, such as `userSpaceOnUse`.
- A value with a CSS function, escape or comment is not checked. Neither are paint, path data, points, transforms,
  coordinates and font names, nor any attribute set with `attributes()` or `addAttribute()`.

## Documentation

Practical guides for composing SVG elements, loading sanitized files, and upgrading the package.

- ⬆️ [Upgrade Guide](UPGRADE.md)
- 🧪 [Testing Guide](https://github.com/ui-awesome/html-svg/blob/main/docs/testing.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/html-svg/reference/) generated from
the PHPDoc in `src/` are published at <https://yii2-framework.github.io/docs/extensions/html-svg/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🤖 [`ui-awesome-html-svg` skill](https://github.com/ui-awesome/html-svg/blob/main/docs/agents.md): immutable SVG
  composition, encoded titles, sanitized file loading and bundled icon references.

If the hosted documentation is unavailable or does not match the installed version, use the installed source PHPDoc,
[repository guides](#documentation), [skill source](skills/ui-awesome-html-svg/SKILL.md), and [changelog](CHANGELOG.md)
for that revision.

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/html-svg.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/html-svg)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/html-svg.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/html-svg)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/html-svg/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-svg/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/html-svg/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F776094320%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/776094320?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/html-svg/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/html-svg)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/html-svg/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/html-svg/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
