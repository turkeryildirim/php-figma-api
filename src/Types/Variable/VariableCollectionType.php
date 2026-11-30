<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Variable;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\KeyTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\RemoteTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class VariableCollectionType extends AbstractType
{
    use IdTrait;
    use NameTrait;
    use KeyTrait;
    use RemoteTrait;

    public readonly ?string $subscribedId;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $modes;
    public readonly ?string $defaultModeId;
    public readonly ?bool $isExtension;
    public readonly ?string $parentVariableCollectionId;
    public readonly ?string $rootVariableCollectionId;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $variableOverrides;
    public readonly ?bool $hiddenFromPublishing;

    /**
     * @var array<string>|null
     */
    public readonly ?array $variableIds;
    public readonly ?string $updatedAt;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->subscribedId  = Helper::asNullableString($data['subscribed_id'] ?? null);
        $this->modes         = Helper::asNullableArray($data['modes'] ?? null);
        $this->defaultModeId = Helper::asNullableString($data['defaultModeId'] ?? null);
        $this->isExtension   = Helper::makeBoolean($data['isExtension'] ?? null);
        $this->parentVariableCollectionId = Helper::asNullableString($data['parentVariableCollectionId'] ?? null);
        $this->rootVariableCollectionId   = Helper::asNullableString($data['rootVariableCollectionId'] ?? null);
        $this->variableOverrides          = Helper::asNullableArray($data['variableOverrides'] ?? null);
        $this->hiddenFromPublishing       = Helper::makeBoolean($data['hiddenFromPublishing'] ?? null);
        $this->variableIds                = Helper::asNullableStringArray($data['variableIds'] ?? null);
        $this->updatedAt                  = Helper::asNullableString($data['updatedAt'] ?? null);
    }
}
