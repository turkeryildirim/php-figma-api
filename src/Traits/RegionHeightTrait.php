<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait RegionHeightTrait
{
    public readonly float|int $regionHeight;
    final protected function __regionHeight(array $data): void
    {
        $this->regionHeight = Helper::asNumber($data['region_height'] ?? null, 0);
    }
}
