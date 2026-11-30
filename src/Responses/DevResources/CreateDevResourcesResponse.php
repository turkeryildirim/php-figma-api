<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\DevResources;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\DevResource\DevResourceType;
use Turker\FigmaAPI\Util\Helper;

final class CreateDevResourcesResponse extends BaseResponse
{
    /**
     * @var DevResourceType[]|null
     */
    public readonly ?array $linksCreated;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $errors;

    public function __construct(array $data)
    {
        $this->linksCreated = Helper::makeArrayOfObjects($data['links_created'] ?? null, DevResourceType::class);
        $this->errors       = Helper::asNullableArray($data['errors'] ?? null);
    }
}
