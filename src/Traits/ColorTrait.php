<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\ColorType;

trait ColorTrait
{
    public readonly ?ColorType $color;
    final protected function __color(array $data): void
    {
        $raw = $data['color'] ?? null;

        $this->color = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new ColorType(Helper::asArray($raw))
            : null;
    }
}
