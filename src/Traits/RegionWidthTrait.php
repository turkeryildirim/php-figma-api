<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait RegionWidthTrait
{
    public readonly float|int $regionWidth;
    final protected function __regionWidth(array $data): void
    {
        $this->regionWidth = Helper::asNumber($data['region_width'] ?? null, 0);
    }
}
