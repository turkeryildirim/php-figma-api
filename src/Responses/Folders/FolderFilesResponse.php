<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Folders;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Project\ProjectFileType;
use Turker\FigmaAPI\Util\Helper;

final class FolderFilesResponse extends BaseResponse
{
    public readonly ?string $name;

    /**
     * @var ProjectFileType[]|null
     */
    public readonly ?array $files;

    public function __construct(array $data)
    {
        $this->name  = Helper::asNullableString($data['name'] ?? null);
        $this->files = Helper::makeArrayOfObjects($data['files'] ?? null, ProjectFileType::class);
    }
}
