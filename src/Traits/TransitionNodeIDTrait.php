<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait TransitionNodeIDTrait
{
    public readonly ?string $transitionNodeID;
    final protected function __transitionNodeID(array $data): void
    {
        $this->transitionNodeID = Helper::asNullableString($data['transitionNodeID'] ?? null);
    }
}
