<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait LastModifiedTrait
{
    public readonly ?string $lastModified;
    final protected function __lastModified(array $data): void
    {
        $this->lastModified = Helper::asNullableString($data['last_modified'] ?? $data['lastModified'] ?? null);
    }
}
