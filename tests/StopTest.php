<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\svg\Stop;
use uiawesome\html\svg\tests\support\stub\Part;
use uiawesome\theme\Theme;

/**
 * Unit tests for {@see Stop} element rendering and attribute handling.
 *
 * Verifies rendered output, theme precedence, and immutability for {@see Stop::tag()}.
 *
 * {@see Stop} for element implementation details.
 * {@see Theme} for the answers that a theme applies.
 */
#[Group('svg')]
final class StopTest extends TestCase
{
    public function testRenderWithContentAttributes(): void
    {
        self::assertEquals(
            <<<HTML
            <stop/>
            HTML,
            Stop::tag()->render(),
            'Failed asserting that element renders correctly with default values.',
        );
    }

    public function testRenderWithOffset(): void
    {
        self::assertEquals(
            <<<HTML
            <stop offset="50%"/>
            HTML,
            Stop::tag()
                ->offset('50%')
                ->render(),
            "Failed asserting that element renders correctly with 'offset' attribute.",
        );
    }

    public function testRenderWithStopColor(): void
    {
        self::assertEquals(
            <<<HTML
            <stop stop-color="#ff0000"/>
            HTML,
            Stop::tag()
                ->stopColor('#ff0000')
                ->render(),
            "Failed asserting that element renders correctly with 'stop-color' attribute.",
        );
    }

    public function testRenderWithStopOpacity(): void
    {
        self::assertEquals(
            <<<HTML
            <stop stop-opacity="0.5"/>
            HTML,
            Stop::tag()
                ->stopOpacity(0.5)
                ->render(),
            "Failed asserting that element renders correctly with 'stop-opacity' attribute.",
        );
    }

    public function testRenderWithTheme(): void
    {
        $theme = Theme::compose()->with(
            Part::ELEMENT,
            [
                'class' => 'default-class',
                'title' => 'default-title',
            ],
        );

        self::assertEquals(
            <<<HTML
            <stop class="default-class" title="default-title"/>
            HTML,
            Stop::tag()
                ->theme($theme, Part::ELEMENT)
                ->render(),
            'Failed asserting that theme answers are applied correctly.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $stop = Stop::tag();

        self::assertNotSame(
            $stop,
            $stop->offset(0),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $stop,
            $stop->stopColor(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
        self::assertNotSame(
            $stop,
            $stop->stopOpacity(null),
            'Should return a new instance when setting the attribute, ensuring immutability.',
        );
    }
}
