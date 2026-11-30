<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Folders;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class FolderMetaResponse extends BaseResponse
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $thumbnailUrl;
    public readonly int|float|null $fileCount;
    public readonly ?string $updatedAt;
    public readonly ?string $createdAt;

    public function __construct(array $data)
    {
        $this->id           = Helper::asNullableString($data['id'] ?? null);
        $this->name         = Helper::asNullableString($data['name'] ?? null);
        $this->thumbnailUrl = Helper::asNullableString($data['thumbnail_url'] ?? null);
        $this->fileCount    = Helper::makeInteger($data['file_count'] ?? null);
        $this->updatedAt    = Helper::asNullableString($data['updated_at'] ?? null);
        $this->createdAt    = Helper::asNullableString($data['created_at'] ?? null);
    }
}
