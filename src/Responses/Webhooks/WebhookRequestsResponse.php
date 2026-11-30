<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Webhooks;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Webhook\WebhookRequestType;
use Turker\FigmaAPI\Util\Helper;

final class WebhookRequestsResponse extends BaseResponse
{
    /**
     * @var WebhookRequestType[]|null
     */
    public readonly ?array $requests;

    public function __construct(array $data)
    {
        $this->requests = Helper::makeArrayOfObjects($data['requests'] ?? null, WebhookRequestType::class);
    }
}
