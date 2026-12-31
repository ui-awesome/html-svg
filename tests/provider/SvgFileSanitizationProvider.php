<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests\provider;

/**
 * Data provider for {@see \uiawesome\html\svg\tests\SvgFileSanitizationTest} test cases.
 */
final class SvgFileSanitizationProvider
{
    /**
     * @phpstan-return array<string, array{string, string}>
     */
    public static function reduced(): array
    {
        return [
            'class rules' => [
                <<<XML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                    <style>.a{fill:#40b3d8;stroke-width:2;font-size:12px} .b{fill:url(#accent)} g .a{fill:red}</style>
                    <path class="a b" d="M1 2L3 4"/>
                </svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="M1 2L3 4" fill="#40b3d8" stroke-width="2"/></svg>
                HTML,
            ],
            'class, id and style' => [
                <<<XML
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" id="logo" style="color: red" viewBox="0 0 16 16">
                    <path class="shape" id="shape" style="fill: red" fill="currentColor" d="M1 2L3 4"/>
                </svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path fill="currentColor" d="M1 2L3 4"/></svg>
                HTML,
            ],
            'defs, gradient and use' => [
                <<<XML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                    <defs>
                        <linearGradient id="accent"><stop offset="0" stop-color="red"/></linearGradient>
                        <path id="shape" d="M1 2L3 4"/>
                    </defs>
                    <use href="#shape"/>
                    <rect width="4" height="4" fill="url(#accent)"/>
                </svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><rect width="4" height="4"/></svg>
                HTML,
            ],
            'label without a namespace' => [
                <<<XML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><title xmlns="">Harbor</title><circle r="4"/></svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><title>Harbor</title><circle r="4"/></svg>
                HTML,
            ],
            'namespace prefix' => [
                <<<XML
                <s:svg xmlns:s="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><s:circle cx="8" cy="8" r="4"/></s:svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><circle cx="8" cy="8" r="4"/></svg>
                HTML,
            ],
            'text' => [
                <<<XML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><text x="1" y="12">A</text><circle r="4"/></svg>
                XML,
                <<<HTML
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><circle r="4"/></svg>
                HTML,
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{string}>
     */
    public static function rejected(): array
    {
        return [
            'DOCTYPE' => [
                <<<XML
                <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="M1 2L3 4"/></svg>
                XML,
            ],
            'input larger than 256 KiB' => [
                '<svg xmlns="http://www.w3.org/2000/svg"><desc>' . str_repeat('a', 262_144) . '</desc></svg>',
            ],
            'invalid UTF-8 bytes' => [
                "<svg xmlns=\"http://www.w3.org/2000/svg\"><title>\xE9t\xE9</title></svg>",
            ],
            'non-UTF-8 encoding declaration' => [
                <<<XML
                <?xml version="1.0" encoding="ISO-8859-1"?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="M1 2L3 4"/></svg>
                XML,
            ],
            'root without SVG namespace' => [
                <<<XML
                <svg viewBox="0 0 16 16"><path d="M1 2L3 4"/></svg>
                XML,
            ],
        ];
    }
}
