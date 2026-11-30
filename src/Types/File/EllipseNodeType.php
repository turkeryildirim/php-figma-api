<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Util\Helper;
use TypeError;

class EllipseNodeType extends VectorNodeType
{
    public readonly ArcDataType $arcData;
    public function __construct(array $data)
    {
        parent::__construct($data);
        $arcData = Helper::makeObject($data['arcData'] ?? null, ArcDataType::class);
        if ($arcData === null) {
            throw new TypeError('Expected arcData to be a valid ArcDataType array.');
        }
        $this->arcData = $arcData;
    }
}
