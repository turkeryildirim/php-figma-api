<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Traits\BackgroundColorTrait;
use Turker\FigmaAPI\Traits\ChildrenTrait;
use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\ScrollBehaviorTrait;
use Turker\FigmaAPI\Traits\TypeTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class CanvasNodeType extends AbstractType
{
    use IdTrait;
    use NameTrait;
    use TypeTrait;
    use ChildrenTrait;
    use BackgroundColorTrait;
    use ScrollBehaviorTrait;

    public readonly ?string $prototypeStartNodeID;
    /**
     * @var FlowStartingPointsType[]|null
     */
    public readonly ?array $flowStartingPoints;
    public readonly ?PrototypeDeviceType $prototypeDevice;
    /**
     * @var MeasurementType[]|null
     */
    public readonly ?array $measurements;


    public function __construct(array $data)
    {
        $this->runTraitMethods($data);

        $this->prototypeStartNodeID = Helper::asNullableString($data['prototypeStartNodeID'] ?? null);

        $this->flowStartingPoints = Helper::makeArrayOfObjects(
            $data['flowStartingPoints'] ?? null,
            FlowStartingPointsType::class
        );

        $this->prototypeDevice = Helper::makeObject(
            $data['prototypeDevice'] ?? null,
            PrototypeDeviceType::class
        );

        $this->measurements = Helper::makeArrayOfObjects($data['measurements'] ?? null, MeasurementType::class);
    }
}
