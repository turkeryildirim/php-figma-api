<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait YTrait
{
    public readonly float|int $y;
    final protected function __y(array $data): void
    {
        $this->y = Helper::asNumber($data['y'] ?? null, 0);
    }
}
