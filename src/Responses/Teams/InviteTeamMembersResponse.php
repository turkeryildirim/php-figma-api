<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Teams;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class InviteTeamMembersResponse extends BaseResponse
{
    /**
     * @var array<mixed>|null
     */
    public readonly ?array $invites;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $errors;

    public function __construct(array $data)
    {
        $this->invites = Helper::asNullableArray($data['invites'] ?? null);
        $this->errors  = Helper::asNullableArray($data['errors'] ?? null);
    }
}
