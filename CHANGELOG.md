# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.9.1 Under development

## 0.9.0 December 31, 2026

- feat!: require PHP `8.4`, move to `uiawesome\html\svg` on `html-core` `0.10`, and allow only the attributes and values of SVG `2`.

## 0.8.1 December 11, 2026

- perf: validate enum-backed attributes with `Validator::oneOfEnum()` and require `ui-awesome/html-helper` `^0.7.9`.
- docs: refine `SKILL.md` for clarity and remove unrelated references.

## 0.8.0 December 10, 2026

- chore: update `.gitattributes` and `.gitignore` for improved file handling and exclusions.
- chore: standardize comments in configuration files and update dependency ignore rules.
- feat!: sanitize `filePath()` with `ui-awesome/svg-sanitizer`, drop Flowbite icons, and refactor SVG setters and Image enums.
- docs: rewrite the `README.md` quick start around one usage scenario and update the installation constraint to `^0.8`.

## 0.7.0 November 15, 2026

- fix: preserve SVG title text and require html-helper `^0.7.3` and svg-sanitize `^1.1.1` for explicit non-SVG rejection.
- chore: remove obsolete scaffold tooling and align package maintenance checks with PHP Forge conventions.
- fix: serialize empty SVG primitives as self-closing elements with XML-compatible attributes, preserving HTML void output.
- chore(deps)!: require html-core 0.9, which throws `ConfigException` for unknown tag configuration keys.
- fix: quote exception message values with single quotes, reuse one SVG sanitizer across renders, and remove enum value-pinning tests.
- docs: add the package AI skill and guide, Security and Built with AI sections, Scorecard workflow and header Coverage badge.

## 0.6.1 October 12, 2026

- refactor: remove prettier and stylelint templates now provided by `php-forge/baseline`.

## 0.6.0 July 31, 2026

- docs: simplify upgrade guidance around SVG base classes and configuration.
- chore!: update dependencies in composer.json.

## 0.5.0 July 30, 2026

- docs: Correct image source order in `README.md` for feature overview.
- docs: add Facebook follow badge, and update logo link in `README.md` to use an anchor tag.
- chore: update dependencies and configuration files and remove copyright and license comments from files.
- ci: replace Super-Linter with reusable quality and security workflows, pin reusable workflow references, group Dependabot updates, and refresh project status badges.
- refactor!: remove `UIAwesome\Html\Svg\Base\BaseSvgBlockTag` and extend `UIAwesome\Html\Core\Element\BaseBlock` in every block-level SVG element.
- feat: implement `ContentInterface`, `AttributesInterface`, and `BlockInterface` in block-level SVG elements through `BaseBlock`.
- feat: expose the full core global attribute surface (`accesskey`, `contenteditable`, `dir`, `draggable`, `hidden`, `itemprop`, `spellcheck`, `title`, `translate`, and related methods) in block-level SVG elements.
- test: add `EnumContractTest` and `EnumContractProvider` freezing the case name and backed value of every package enum.
- test: replace `SimpleFactory::setDefaults()`, `addDefaultProvider()`, and `addThemeProvider()` usage with `Config`, `ComponentContext`, and factory arguments.
- test: remove `BaseSvgBlockTagTest` and the `InspectableSvgBlockTag`, `DefaultProvider`, and `DefaultThemeProvider` stubs.
- fix: remove hardcoded Tailwind CSS classes from the `Bootstrap5` bundled icons (`globe`, `moon`, `sun`).

## 0.4.1 May 21, 2026

- chore: migrate to `yii2-extensions/scaffold` consumer model with `php-forge/baseline^0.1` and `php-forge/coding-standard^0.3`.
- chore: skip `HeredocIndentationFixer` in `php-forge/coding-standard` to preserve heredoc alignment in tests.
- chore: update dependencies and configuration files.
- feat: add `Svg::icon()` and `Svg::iconPath()` to resolve bundled icon references in the form `Collection:name`.
- feat: add bundled icon reference functionality with `Svg::icon()` and `Svg::iconPath()` in `README.md` usage examples.

## 0.4.0 May 02, 2026

- refactor: prepare the 0.4.0 release with concrete SVG attribute APIs, dependency updates, docs, and tests.

## 0.3.2 January 28, 2026

- docs: add an automated refactoring section to the testing documentation.
- docs: update testing examples for running Composer scripts with arguments.
- docs: update command syntax in `development.md` and `testing.md` for clarity and consistency.
- chore: remove the redundant ignore rule in `actionlint.yml` and update the Rector command.

## 0.3.1 January 24, 2026

- chore: add `php-forge/coding-standard` to development dependencies for code quality checks.
- docs: remove references to `ecs.php` and `rector.php` from development documentation.

## 0.3.0 January 20, 2026

- refactor: improve codebase performance.
- feat: add the `SvgBlock` enum for SVG tag representation.
- feat: add base SVG tag classes and initial SVG element classes.
- feat: add SVG attribute APIs for paint, geometry, text, gradient, marker, mask, path, pattern, and stop attributes.
- feat: add SVG element classes including `Circle`, `ClipPath`, `Defs`, `Ellipse`, `Filter`, `ForeignObject`, `G`, `Image`, `Line`, `LinearGradient`, `Marker`, `Mask`, `Path`, `Pattern`, `Polygon`, `Polyline`, `RadialGradient`, `Rect`, `Stop`, `Svg`, `Symbol`, `Text`, and `Uses`.
- feat: add enum-backed value validation for supported SVG attribute values.
- feat: add `ui-awesome/html-mixin` integration for shared attribute and mixin behavior.
- fix: standardize SVG attribute validation, exception messages, and supported scalar value handling.
- fix: update SVG attribute and element documentation links to current specifications.
- fix: improve rendering tests for SVG elements and global attributes.
- refactor: rename SVG attribute constants from `SvgProperty` to `SvgAttribute`.
- refactor: standardize provider and test structures for SVG attribute coverage.
- docs: standardize PHPDoc headers and descriptions across SVG source, tests, and providers.
- docs: update `README.md`, testing documentation, and workflow documentation with SVG usage examples.
- chore: update configuration, memory limits, and development dependencies for release tooling.

## 0.2.0 March 31, 2024

- feat: add `ui-awesome/html-core` as the rendering foundation and remove direct `ui-awesome/html-helper` usage.

## 0.1.0 March 22, 2024

- feat: initial development release.
