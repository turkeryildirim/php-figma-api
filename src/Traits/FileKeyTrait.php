<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait FileKeyTrait
{
    public readonly ?string $filekey;
    final protected function __filekey(array $data): void
    {
        $this->filekey = Helper::asNullableString($data['file_key'] ?? $data['filekey'] ?? null);
    }
}
