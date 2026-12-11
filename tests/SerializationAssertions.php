<?php

declare(strict_types=1);

namespace Tests;

use Growsurf\Core\Contracts\BaseModel;
use PHPUnit\Framework\Assert;

/** @internal */
trait SerializationAssertions
{
    /** @return array<array-key, mixed> */
    private static function serializedFields(BaseModel $model): array
    {
        $fields = $model->jsonSerialize();
        Assert::assertIsArray($fields);

        return $fields;
    }
}
