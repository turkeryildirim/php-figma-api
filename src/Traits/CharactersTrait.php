<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait CharactersTrait
{
    public readonly string $characters;
    final protected function __characters(array $data): void
    {
        $this->characters = Helper::asString($data['characters'] ?? null);
    }
}
