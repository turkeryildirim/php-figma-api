<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;
use Turker\FigmaAPI\Types\File\DocumentNodeType;

trait DocumentTrait
{
    public readonly ?DocumentNodeType $document;
    final protected function __document(array $data): void
    {
        $raw = $data['document'] ?? null;

        $this->document = !in_array($raw, [null, false, '', '0', 0, 0.0, []], true)
            ? new DocumentNodeType(Helper::asArray($raw))
            : null;
    }
}
