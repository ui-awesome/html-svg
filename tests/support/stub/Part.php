<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests\support\stub;

/**
 * Stub for the parts that a theme answers for.
 */
enum Part
{
    /**
     * The element part of the theme.
     */
    case ELEMENT;

    /**
     * The icon part of the theme.
     */
    case ICON;
}
