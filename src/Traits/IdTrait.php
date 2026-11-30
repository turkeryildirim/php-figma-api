<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait IdTrait
{
    public readonly string $id;
    final protected function __id(array $data): void
    {
        $this->id = Helper::asString($data['id'] ?? null);
    }
}
