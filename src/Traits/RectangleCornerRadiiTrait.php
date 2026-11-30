<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait RectangleCornerRadiiTrait
{
    /**
     * @var int[]|float[]|null
     */
    public readonly ?array $rectangleCornerRadii;
    final protected function __rectangleCornerRadii(array $data): void
    {
        $rectangleCornerRadii = null;
        $rawRadii             = $data['rectangleCornerRadii'] ?? null;
        if (is_array($rawRadii) && $rawRadii !== []) {
            $rectangleCornerRadii = [];
            foreach ($rawRadii as $rcr) {
                $rectangleCornerRadii[] = Helper::asNumber($rcr);
            }
        }
        $this->rectangleCornerRadii = $rectangleCornerRadii;
    }
}
