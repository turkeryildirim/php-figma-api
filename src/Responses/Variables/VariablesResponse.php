<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Variables;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Variable\VariableCollectionType;
use Turker\FigmaAPI\Types\Variable\VariableType;
use Turker\FigmaAPI\Util\Helper;

final class VariablesResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;

    /**
     * @var array<int|string, VariableType>|null
     */
    public readonly ?array $variables;

    /**
     * @var array<int|string, VariableCollectionType>|null
     */
    public readonly ?array $variableCollections;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $meta = Helper::asNullableArray($data['meta'] ?? null);

        $this->variables = Helper::makeArrayOfObjects(
            is_array($meta) ? ($meta['variables'] ?? null) : null,
            VariableType::class,
            true
        );

        $this->variableCollections = Helper::makeArrayOfObjects(
            is_array($meta) ? ($meta['variableCollections'] ?? null) : null,
            VariableCollectionType::class,
            true
        );
    }
}
