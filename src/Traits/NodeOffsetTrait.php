<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\Common\VectorType;

trait NodeOffsetTrait
{
    public readonly ?VectorType $nodeOffset;
    final protected function __nodeOffset(array $data): void
    {
        $raw = $data['node_offset'] ?? null;

        $this->nodeOffset = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new VectorType(Helper::asArray($raw))
            : null;
    }
}
