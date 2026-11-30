<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\DevResources;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\DevResource\DevResourceType;
use Turker\FigmaAPI\Util\Helper;

final class DevResourcesResponse extends BaseResponse
{
    /**
     * @var DevResourceType[]|null
     */
    public readonly ?array $devResources;

    public function __construct(array $data)
    {
        $this->devResources = Helper::makeArrayOfObjects($data['dev_resources'] ?? null, DevResourceType::class);
    }
}
