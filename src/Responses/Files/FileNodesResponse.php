<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Files;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\File\FileNodeType;
use Turker\FigmaAPI\Util\Helper;

final class FileNodesResponse extends BaseResponse
{
    public readonly ?string $name;
    public readonly ?string $role;
    public readonly ?string $lastModified;
    public readonly ?string $thumbnailUrl;
    public readonly ?string $version;
    /**
     * @var FileNodeType[]|null
     */
    public readonly ?array $nodes;

    public function __construct(array $data)
    {
        $this->name         = Helper::asNullableString($data['name'] ?? null);
        $this->role         = Helper::asNullableString($data['role'] ?? null);
        $this->lastModified = Helper::asNullableString($data['lastModified'] ?? null);
        $this->thumbnailUrl = Helper::asNullableString($data['thumbnailUrl'] ?? null);
        $this->version      = Helper::asNullableString($data['version'] ?? null);
        $this->nodes        = Helper::makeArrayOfObjects($data['nodes'] ?? null, FileNodeType::class, true);
    }
}
