<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Enums\File\ConnectorMagnetEnum;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\Common\VectorType;
use Turker\FigmaAPI\Util\Helper;
use TypeError;

class ConnectorEndpointType extends AbstractType
{
    public readonly string $endpointNodeId;
    public readonly VectorType $position;
    public readonly ?string $magnet;

    public function __construct(array $data)
    {
        $this->endpointNodeId = Helper::asString($data['endpointNodeId'] ?? null);

        $position = Helper::makeObject(
            $data['position'] ?? null,
            VectorType::class
        );
        if ($position === null) {
            throw new TypeError('Expected position to be a valid VectorType array.');
        }
        $this->position = $position;

        $this->magnet = Helper::makeFromEnum(
            Helper::asNullableString($data['magnet'] ?? null),
            ConnectorMagnetEnum::class
        );
    }
}
