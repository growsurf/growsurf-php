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
    use SdkModel {
        __unserialize as private restoreProperties;
    }

    /** @param array<string, mixed> $data */
    public function __unserialize(array $data): void
    {
        // Response hydration skips the constructor. Unset optional fields so reads use __get()
        // and only keys supplied by the response appear in JSON.
        $this->initialize();
        $this->restoreProperties($data);
    }
}
