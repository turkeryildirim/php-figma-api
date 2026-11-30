<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait ScrollBehaviorTrait
{
    public readonly ?string $scrollBehavior;
    final protected function __scrollBehavior(array $data): void
    {
        $this->scrollBehavior = Helper::asNullableString($data['scrollBehavior'] ?? null);
    }
}
