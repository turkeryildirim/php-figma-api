<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait XTrait
{
    public readonly float|int $x;
    final protected function __x(array $data): void
    {
        $this->x = Helper::asNumber($data['x'] ?? null, 0);
    }
}
