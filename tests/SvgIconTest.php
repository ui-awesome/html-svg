<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\svg\Svg;
use uiawesome\html\svg\tests\provider\SvgIconProvider;
use uiawesome\svg\sanitizer\Sanitizer;

/**
 * Unit tests for the icons bundled with {@see Svg::icon()}.
 *
 * {@see SvgIconProvider} for test case data providers.
 */
#[Group('svg')]
final class SvgIconTest extends TestCase
{
    #[DataProviderExternal(SvgIconProvider::class, 'icons')]
    public function testBundledIconIsAlreadySanitized(string $reference, string $expected): void
    {
        $sanitizer = new Sanitizer();

        self::assertSame(
            $expected,
            $sanitizer->sanitize((string) file_get_contents(Svg::iconPath($reference))),
            'Sanitizer must keep every element and attribute of the bundled file.',
        );
        self::assertSame(
            $expected,
            $sanitizer->sanitize($expected),
            'Rendered icon must be a fixed point of the sanitizer.',
        );
    }

    public function testProviderCoversEveryBundledIcon(): void
    {
        $files = glob(dirname(__DIR__) . '/assets/icons/*/*.svg');

        self::assertNotFalse(
            $files,
            'Bundled icons must be listable.',
        );

        $references = [];

        foreach ($files as $file) {
            $references[] = basename(dirname($file)) . ':' . basename($file, '.svg');
        }

        $provided = array_keys(SvgIconProvider::icons());

        sort($references);
        sort($provided);

        self::assertSame(
            $references,
            $provided,
            'Every bundled icon must have an expected output.',
        );
    }

    #[DataProviderExternal(SvgIconProvider::class, 'icons')]
    public function testRenderBundledIcon(string $reference, string $expected): void
    {
        self::assertSame(
            $expected,
            Svg::icon($reference)->render(),
            'Rendered icon must match the bundled file.',
        );
    }
}
