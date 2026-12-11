<?php

declare(strict_types=1);

namespace Growsurf\Core\Concerns;

/**
 * @internal
 *
 * @template-covariant Shape of array<string, mixed>
 */
trait InitializesOptionalResponseFields
{
    /** @use SdkModel<Shape> */
    use SdkModel;
}
