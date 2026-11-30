<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait StrokeDashesTrait
{
    /**
     * @var int[]|float[]|null
     */
    public readonly ?array $strokeDashes;
    final protected function __strokeDashes(array $data): void
    {
        $raw = Helper::asNullableArray($data['strokeDashes'] ?? null);
        if ($raw === null) {
            $this->strokeDashes = null;
            return;
        }

        $dashes = [];
        foreach ($raw as $dash) {
            $dashes[] = Helper::asNumber($dash);
        }
        $this->strokeDashes = $dashes;
    }
}
