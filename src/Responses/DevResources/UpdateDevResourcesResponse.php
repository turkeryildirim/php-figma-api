<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\DevResources;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\DevResource\DevResourceType;
use Turker\FigmaAPI\Util\Helper;

final class UpdateDevResourcesResponse extends BaseResponse
{
    /**
     * @var DevResourceType[]|null
     */
    public readonly ?array $linksUpdated;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $errors;

    public function __construct(array $data)
    {
        $this->linksUpdated = Helper::makeArrayOfObjects($data['links_updated'] ?? null, DevResourceType::class);
        $this->errors       = Helper::asNullableArray($data['errors'] ?? null);
    }
}
