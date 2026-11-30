<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\EasingType;

trait TransitionEasingTrait
{
    public readonly ?EasingType $transitionEasing;
    final protected function __transitionEasing(array $data): void
    {
        $raw = $data['transitionEasing'] ?? null;

        $this->transitionEasing = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new EasingType(Helper::asArray($raw))
            : null;
    }
}
