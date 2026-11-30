<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Enums\File\LineTypesEnum;
use Turker\FigmaAPI\Traits\CharactersTrait;
use Turker\FigmaAPI\Util\Helper;

class TextNodeType extends VectorNodeType
{
    use CharactersTrait;

    public readonly ?TypeStyleType $style;
    public readonly ?array $characterStyleOverrides;
    public readonly ?array $styleOverrideTable;
    public readonly ?string $lineTypes;
    public readonly ?array $lineIndentations;
    public function __construct(array $data)
    {
        parent::__construct($data);

        $this->style                   = Helper::makeObject($data['style'] ?? null, TypeStyleType::class);
        $this->characterStyleOverrides = Helper::asNullableArray($data['characterStyleOverrides'] ?? null);
        $this->lineIndentations        = Helper::asNullableArray($data['lineIndentations'] ?? null);

        $this->styleOverrideTable = Helper::makeArrayOfObjects(
            $data['styleOverrideTable'] ?? null,
            TypeStyleType::class,
            true
        );

        $this->lineTypes = Helper::makeFromEnum(
            Helper::asNullableString($data['lineTypes'] ?? null),
            LineTypesEnum::class
        );
    }
}
