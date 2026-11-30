<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait UpdatedAtTrait
{
    public readonly ?string $updatedAt;
    final protected function __updatedAt(array $data): void
    {
        $this->updatedAt = Helper::asNullableString($data['updated_at'] ?? null);
    }
}
