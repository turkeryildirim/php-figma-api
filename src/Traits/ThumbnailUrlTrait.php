<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait ThumbnailUrlTrait
{
    public readonly ?string $thumbnailUrl;
    final protected function __thumbnailUrl(array $data): void
    {
        $this->thumbnailUrl = Helper::asNullableString($data['thumbnail_url'] ?? $data['thumbnailUrl'] ?? null);
    }
}
