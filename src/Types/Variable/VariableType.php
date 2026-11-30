<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Variable;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\KeyTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\RemoteTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class VariableType extends AbstractType
{
    use IdTrait;
    use NameTrait;
    use KeyTrait;
    use RemoteTrait;

    public readonly ?string $subscribedId;
    public readonly ?string $variableCollectionId;
    public readonly ?string $resolvedType;
    public readonly ?string $resolvedDataType;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $valuesByMode;
    public readonly ?bool $hiddenFromPublishing;

    /**
     * @var array<string>|null
     */
    public readonly ?array $scopes;

    /**
     * @var array<string>|null
     */
    public readonly ?array $codeSyntax;
    public readonly ?bool $deletedButReferenced;
    public readonly ?string $updatedAt;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->subscribedId         = Helper::asNullableString($data['subscribed_id'] ?? null);
        $this->variableCollectionId = Helper::asNullableString($data['variableCollectionId'] ?? null);
        $this->resolvedType         = Helper::asNullableString($data['resolvedType'] ?? null);
        $this->resolvedDataType     = Helper::asNullableString($data['resolvedDataType'] ?? null);
        $this->valuesByMode         = Helper::asNullableArray($data['valuesByMode'] ?? null);
        $this->hiddenFromPublishing = Helper::makeBoolean($data['hiddenFromPublishing'] ?? null);
        $this->scopes               = Helper::asNullableStringArray($data['scopes'] ?? null);
        $this->codeSyntax           = Helper::asNullableStringArray($data['codeSyntax'] ?? null);
        $this->deletedButReferenced = Helper::makeBoolean($data['deletedButReferenced'] ?? null);
        $this->updatedAt            = Helper::asNullableString($data['updatedAt'] ?? null);
    }
}
