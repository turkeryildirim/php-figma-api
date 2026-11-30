<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Traits\BranchesTrait;
use Turker\FigmaAPI\Traits\ComponentSetsTrait;
use Turker\FigmaAPI\Traits\ComponentsTrait;
use Turker\FigmaAPI\Traits\DocumentTrait;
use Turker\FigmaAPI\Traits\LastModifiedTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\StylesTrait;
use Turker\FigmaAPI\Traits\ThumbnailUrlTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class FileType extends AbstractType
{
    use NameTrait;
    use BranchesTrait;
    use StylesTrait;
    use LastModifiedTrait;
    use ThumbnailUrlTrait;
    use ComponentsTrait;
    use ComponentSetsTrait;
    use DocumentTrait;

    public readonly ?string $role;
    public readonly ?string $version;
    public readonly ?string $mainFileKey;
    public readonly ?string $editorType;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);

        $this->role        = Helper::asNullableString($data['role'] ?? null);
        $this->version     = Helper::asNullableString($data['version'] ?? null);
        $this->mainFileKey = Helper::asNullableString($data['mainFileKey'] ?? null);
        $this->editorType  = Helper::asNullableString($data['editorType'] ?? null);
    }
}
