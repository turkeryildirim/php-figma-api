<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\AiUsage;

use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class AiUsageDailyRowType extends AbstractType
{
    public readonly ?string $planId;
    public readonly ?string $userId;
    public readonly ?string $userEmail;
    public readonly ?string $day;
    public readonly ?string $editorType;
    public readonly int|float|null $seatCreditsSum;
    public readonly int|float|null $planCreditsSum;
    public readonly ?string $workspaceId;
    public readonly ?string $workspaceName;
    public readonly ?string $teamId;
    public readonly ?string $teamName;
    public readonly ?string $licenseGroupId;
    public readonly ?string $licenseGroupName;
    public readonly ?string $meteringPeriodStart;
    public readonly ?string $meteringPeriodEnd;

    public function __construct(array $data)
    {
        $this->planId              = Helper::asNullableString($data['plan_id'] ?? null);
        $this->userId              = Helper::asNullableString($data['user_id'] ?? null);
        $this->userEmail           = Helper::asNullableString($data['user_email'] ?? null);
        $this->day                 = Helper::asNullableString($data['day'] ?? null);
        $this->editorType          = Helper::asNullableString($data['editor_type'] ?? null);
        $this->seatCreditsSum      = Helper::makeInteger($data['seat_credits_sum'] ?? null);
        $this->planCreditsSum      = Helper::makeInteger($data['plan_credits_sum'] ?? null);
        $this->workspaceId         = Helper::asNullableString($data['workspace_id'] ?? null);
        $this->workspaceName       = Helper::asNullableString($data['workspace_name'] ?? null);
        $this->teamId              = Helper::asNullableString($data['team_id'] ?? null);
        $this->teamName            = Helper::asNullableString($data['team_name'] ?? null);
        $this->licenseGroupId      = Helper::asNullableString($data['license_group_id'] ?? null);
        $this->licenseGroupName    = Helper::asNullableString($data['license_group_name'] ?? null);
        $this->meteringPeriodStart = Helper::asNullableString($data['metering_period_start'] ?? null);
        $this->meteringPeriodEnd   = Helper::asNullableString($data['metering_period_end'] ?? null);
    }
}
