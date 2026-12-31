<?php

declare(strict_types=1);

namespace uiawesome\html\svg\tests\support\stub;

/**
 * Integer-backed title rejected by the string-only title contract.
 */
enum NumericTitle: int
{
    case ZERO = 0;
}
