<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait FileKeyTrait
{
    public readonly ?string $fileKey;
    final protected function __fileKey(array $data): void
    {
        $this->fileKey = Helper::asNullableString($data['file_key'] ?? $data['fileKey'] ?? $data['filekey'] ?? null);
    }
}
