<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Folder;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class FolderType extends AbstractType
{
    use IdTrait;
    use NameTrait;

    public readonly ?string $parentFolderId;
    public readonly ?string $sharingAudienceControl;
    public readonly ?string $createdAt;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->parentFolderId         = Helper::asNullableString($data['parent_folder_id'] ?? null);
        $this->sharingAudienceControl = Helper::asNullableString($data['sharing_audience_control'] ?? null);
        $this->createdAt              = Helper::asNullableString($data['created_at'] ?? null);
    }
}
