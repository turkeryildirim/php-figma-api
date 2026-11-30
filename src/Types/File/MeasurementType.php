<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;
use TypeError;

class MeasurementType extends AbstractType
{
    use IdTrait;

    public readonly ?string $freeText;
    public readonly ?MeasurementStartEndType $start;
    public readonly MeasurementOffsetInnerType|MeasurementOffsetOuterType $offset;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->freeText = Helper::asNullableString($data['freeText'] ?? null);

        $this->start = Helper::makeObject(
            $data['start'] ?? null,
            MeasurementStartEndType::class
        );

        $rawOffset = Helper::asArray($data['offset'] ?? null);
        $offset    = array_key_exists('fixed', $rawOffset)
            ? Helper::makeObject($rawOffset, MeasurementOffsetOuterType::class)
            : Helper::makeObject($rawOffset, MeasurementOffsetInnerType::class);

        if ($offset === null) {
            throw new TypeError('Expected offset to be a valid MeasurementOffset array.');
        }

        $this->offset = $offset;
    }
}
