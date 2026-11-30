<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Team;

use Turker\FigmaAPI\Traits\CreatedAtTrait;
use Turker\FigmaAPI\Traits\DescriptionTrait;
use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class TeamType extends AbstractType
{
    use IdTrait;
    use NameTrait;
    use DescriptionTrait;
    use CreatedAtTrait;

    public readonly ?string $sharingAudienceControl;
    public readonly ?string $orgDiscoverability;
    public readonly ?string $workspaceId;
    public readonly ?string $ownerUserId;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->sharingAudienceControl = Helper::asNullableString($data['sharing_audience_control'] ?? null);
        $this->orgDiscoverability     = Helper::asNullableString($data['org_discoverability'] ?? null);
        $this->workspaceId            = Helper::asNullableString($data['workspace_id'] ?? null);
        $this->ownerUserId            = Helper::asNullableString($data['owner_user_id'] ?? null);
    }
}
