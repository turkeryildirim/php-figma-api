<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait DescriptionTrait
{
    public readonly ?string $description;
    final protected function __description(array $data): void
    {
        $this->description = Helper::asNullableString($data['description'] ?? null);
    }
}
