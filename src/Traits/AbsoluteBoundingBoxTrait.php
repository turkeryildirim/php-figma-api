<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\RectangleType;

trait AbsoluteBoundingBoxTrait
{
    public readonly ?RectangleType $absoluteBoundingBox;
    final protected function __absoluteBoundingBox(array $data): void
    {
        $raw = $data['absoluteBoundingBox'] ?? null;

        $this->absoluteBoundingBox = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new RectangleType(Helper::asArray($raw))
            : null;
    }
}
