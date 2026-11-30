<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Folders;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Folder\FolderType;

final class FolderResponse extends BaseResponse
{
    public readonly FolderType $folder;

    public function __construct(array $data)
    {
        $this->folder = new FolderType($data);
    }
}
