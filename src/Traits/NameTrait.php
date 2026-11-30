<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait NameTrait
{
    public readonly ?string $name;
    final protected function __name(array $data): void
    {
        $this->name = Helper::asNullableString($data['name'] ?? null);
    }
}
