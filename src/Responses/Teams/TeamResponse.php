<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Teams;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Team\TeamType;

final class TeamResponse extends BaseResponse
{
    public readonly TeamType $team;

    public function __construct(array $data)
    {
        $this->team = new TeamType($data);
    }
}
