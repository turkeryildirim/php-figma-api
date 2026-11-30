<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\ThumbnailUrlTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\User\UserType;
use Turker\FigmaAPI\Util\Helper;

class FileMetaType extends AbstractType
{
    use NameTrait;
    use ThumbnailUrlTrait;

    public readonly ?UserType $creator;
    public readonly ?UserType $lastTouchedBy;
    public readonly ?string $folderName;
    public readonly ?string $lastTouchedAt;
    public readonly ?string $role;
    public readonly ?string $version;
    public readonly ?string $linkAccess;
    public readonly ?string $url;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);

        $this->role          = Helper::asNullableString($data['role'] ?? null);
        $this->lastTouchedAt = Helper::asNullableString($data['last_touched_at'] ?? null);
        $this->folderName    = Helper::asNullableString($data['folder_name'] ?? null);
        $this->version       = Helper::asNullableString($data['version'] ?? null);
        $this->linkAccess    = Helper::asNullableString($data['link_access'] ?? null);
        $this->url           = Helper::asNullableString($data['url'] ?? null);
        $this->creator       = Helper::makeObject($data['creator'] ?? null, UserType::class);
        $this->lastTouchedBy = Helper::makeObject($data['last_touched_by'] ?? null, UserType::class);
    }
}
