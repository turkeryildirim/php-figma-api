<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait KeyTrait
{
    public readonly string $key;
    final protected function __key(array $data): void
    {
        $this->key = Helper::asString($data['key'] ?? null);
    }
}
