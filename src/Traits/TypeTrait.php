<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait TypeTrait
{
    public readonly string $type;
    final protected function __type(array $data): void
    {
        $this->type = Helper::asString($data['type'] ?? null);
    }
}
