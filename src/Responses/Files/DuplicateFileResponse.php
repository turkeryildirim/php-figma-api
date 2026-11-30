<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Files;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class DuplicateFileResponse extends BaseResponse
{
    public readonly ?string $fileKey;
    public readonly ?string $name;
    public readonly ?string $folderId;
    public readonly ?string $editorType;
    public readonly ?string $createdAt;

    public function __construct(array $data)
    {
        $this->fileKey    = Helper::asNullableString($data['file_key'] ?? null);
        $this->name       = Helper::asNullableString($data['name'] ?? null);
        $this->folderId   = Helper::asNullableString($data['folder_id'] ?? null);
        $this->editorType = Helper::asNullableString($data['editor_type'] ?? null);
        $this->createdAt  = Helper::asNullableString($data['created_at'] ?? null);
    }
}
