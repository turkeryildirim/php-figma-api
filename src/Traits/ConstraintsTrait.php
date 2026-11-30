<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\LayoutConstraintType;

trait ConstraintsTrait
{
    public readonly ?LayoutConstraintType $constraints;
    final protected function __constraints(array $data): void
    {
        $raw = $data['constraints'] ?? null;

        $this->constraints = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new LayoutConstraintType(Helper::asArray($raw))
            : null;
    }
}
