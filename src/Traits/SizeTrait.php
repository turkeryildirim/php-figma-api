<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\Common\VectorType;

trait SizeTrait
{
    public readonly ?VectorType $size;
    final protected function __size(array $data): void
    {
        $raw = $data['size'] ?? null;

        $this->size = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new VectorType(Helper::asArray($raw))
            : null;
    }
}
