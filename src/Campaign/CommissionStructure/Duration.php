<?php

declare(strict_types=1);

namespace Growsurf\Campaign\CommissionStructure;

/** How long commissions continue to be earned for a referred customer. */
enum Duration: string
{
    case FOREVER = 'FOREVER';

    case REPEATING = 'REPEATING';

    case ONCE = 'ONCE';
}
