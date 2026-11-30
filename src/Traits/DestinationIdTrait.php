<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait DestinationIdTrait
{
    public readonly ?string $destinationId;
    final protected function __destinationId(array $data): void
    {
        $this->destinationId = Helper::asNullableString($data['destinationId'] ?? null);
    }
}
