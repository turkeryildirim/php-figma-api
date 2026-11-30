<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait CreatedAtTrait
{
    public readonly string $createdAt;
    final protected function __createdAt(array $data): void
    {
        $this->createdAt = Helper::asString($data['created_at'] ?? null);
    }
}
