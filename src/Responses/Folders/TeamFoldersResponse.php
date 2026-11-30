<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Folders;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Folder\FolderType;
use Turker\FigmaAPI\Util\Helper;

final class TeamFoldersResponse extends BaseResponse
{
    public readonly ?string $name;

    /**
     * @var FolderType[]|null
     */
    public readonly ?array $folders;

    public function __construct(array $data)
    {
        $this->name    = Helper::asNullableString($data['name'] ?? null);
        $this->folders = Helper::makeArrayOfObjects($data['folders'] ?? null, FolderType::class);
    }
}
