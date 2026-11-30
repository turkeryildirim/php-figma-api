<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Enums\File\PaintSolidScaleModeEnum;
use Turker\FigmaAPI\Enums\File\PaintTypeEnum;
use Turker\FigmaAPI\Traits\BlendModeTrait;
use Turker\FigmaAPI\Traits\BoundVariablesTrait;
use Turker\FigmaAPI\Traits\ColorTrait;
use Turker\FigmaAPI\Traits\OpacityTrait;
use Turker\FigmaAPI\Traits\VisibleTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\Common\VectorType;
use Turker\FigmaAPI\Util\Helper;

class PaintType extends AbstractType
{
    use VisibleTrait;
    use ColorTrait;
    use BlendModeTrait;
    use OpacityTrait;
    use BoundVariablesTrait;

    public readonly ?string $type;
     /**
     * @var VectorType[]|null
     */
    public readonly ?array $gradientHandlePositions;
    /**
     * @var ColorStopType[]|null
     */
    public readonly ?array $gradientStops;
    public readonly ?string $scaleMode;
    public readonly ?array $imageTransform;
    public readonly int|float|null $scalingFactor;
    public readonly int|float|null $rotation;
    public readonly ?string $imageRef;
    /**
     * @var ImageFiltersType[]|null
     */
    public readonly ?array $filters;
    public readonly ?string $gifRef;


    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->type = Helper::makeFromEnum(
            Helper::asNullableString($data['type'] ?? null),
            PaintTypeEnum::class
        );

        $this->gradientHandlePositions = Helper::makeArrayOfObjects(
            $data['gradientHandlePositions'] ?? null,
            VectorType::class
        );

        $this->gradientStops = Helper::makeArrayOfObjects(
            $data['gradientStops'] ?? null,
            ColorStopType::class
        );

        $this->scaleMode = Helper::makeFromEnum(
            Helper::asNullableString($data['scaleMode'] ?? null),
            PaintSolidScaleModeEnum::class
        );

        $rawTransform         = $data['imageTransform'] ?? null;
        $this->imageTransform = !in_array($rawTransform, [null, false, '', '0', 0, 0.0, []], true)
            ? Helper::toArrayMatrix(Helper::asString($rawTransform))
            : null;

        $this->scalingFactor = Helper::makeInteger($data['scalingFactor'] ?? null);
        $this->rotation      = Helper::makeInteger($data['rotation'] ?? null);
        $this->imageRef      = Helper::asNullableString($data['imageRef'] ?? null);
        $this->gifRef        = Helper::asNullableString($data['gifRef'] ?? null);
        $this->filters       = Helper::makeArrayOfObjects($data['filters'] ?? null, ImageFiltersType::class);
    }
}
