<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use RuntimeException;
use uiawesome\html\svg\exception\Message;
use uiawesome\html\svg\Svg;
use uiawesome\html\svg\tests\provider\SvgFileSanitizationProvider;

/**
 * Unit tests for {@see Svg} file content sanitization by `ui-awesome/svg-sanitizer`.
 *
 * {@see SvgFileSanitizationProvider} for test case data providers.
 */
#[Group('svg')]
final class SvgFileSanitizationTest extends TestCase
{
    /**
     * Temporary SVG file written by the current test, or an empty string.
     */
    private string $file = '';

    public function testRenderInjectsBuilderAttributesAfterSanitizing(): void
    {
        $file = $this->write(
            <<<XML
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 16 16"><path d="M1 2L3 4"/></svg>
            XML,
        );

        self::assertSame(
            <<<HTML
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="w-4 h-4" id="logo"><path d="M1 2L3 4"/></svg>
            HTML,
            Svg::tag()
                ->filePath($file)
                ->class('w-4 h-4')
                ->id('logo')
                ->render(),
            'Builder attributes must be appended to the sanitized root.',
        );
    }

    #[DataProviderExternal(SvgFileSanitizationProvider::class, 'reduced')]
    public function testRenderKeepsStaticIconSubset(string $svg, string $expected): void
    {
        self::assertSame(
            $expected,
            Svg::tag()
                ->filePath($this->write($svg))
                ->render(),
            'Only the static icon subset must remain.',
        );
    }

    #[DataProviderExternal(SvgFileSanitizationProvider::class, 'rejected')]
    public function testThrowRuntimeExceptionForRejectedDocument(string $svg): void
    {
        $file = $this->write($svg);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            Message::FAILED_TO_SANITIZE_SVG->getMessage($file),
        );

        Svg::tag()->filePath($file)->render();
    }

    protected function tearDown(): void
    {
        if ($this->file !== '' && is_file($this->file)) {
            unlink($this->file);
        }

        $this->file = '';
    }

    private function write(string $svg): string
    {
        $file = tempnam(sys_get_temp_dir(), 'html-svg-');

        self::assertIsString(
            $file,
            'Temporary file must be created.',
        );
        self::assertNotFalse(
            file_put_contents($file, $svg),
            'Temporary file must be written.',
        );

        return $this->file = $file;
    }
}
