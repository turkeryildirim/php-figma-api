<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\DevStatusType;

trait DevStatusTrait
{
    public readonly ?DevStatusType $devStatus;
    final protected function __devStatus(array $data): void
    {
        $raw = $data['devStatus'] ?? null;

        $this->devStatus = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new DevStatusType(Helper::asArray($raw))
            : null;
    }
}
