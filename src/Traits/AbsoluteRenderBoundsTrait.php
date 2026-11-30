<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\RectangleType;

trait AbsoluteRenderBoundsTrait
{
    public readonly ?RectangleType $absoluteRenderBounds;
    final protected function __absoluteRenderBounds(array $data): void
    {
        $raw = $data['absoluteRenderBounds'] ?? null;

        $this->absoluteRenderBounds = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new RectangleType(Helper::asArray($raw))
            : null;
    }
}
