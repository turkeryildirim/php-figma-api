<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait RelativeTransformTrait
{
    public readonly ?array $relativeTransform;
    final protected function __relativeTransform(array $data): void
    {
        $raw = $data['relativeTransform'] ?? null;
        $this->relativeTransform = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? Helper::toArrayMatrix(Helper::asString($raw))
            : null;
    }
}
