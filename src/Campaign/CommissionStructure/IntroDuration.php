<?php

declare(strict_types=1);

namespace Growsurf\Campaign\CommissionStructure;

/** How long the introductory commission rate applies. */
enum IntroDuration: string
{
    case REPEATING = 'REPEATING';

    case ONCE = 'ONCE';
}
