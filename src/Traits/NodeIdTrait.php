<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait NodeIdTrait
{
    public readonly ?string $nodeId;
    final protected function __nodeId(array $data): void
    {
        $this->nodeId = Helper::asNullableString($data['node_id'] ?? $data['nodeId'] ?? null);
    }
}
