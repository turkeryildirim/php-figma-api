<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Webhooks;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Webhook\WebhookType;

final class WebhookResponse extends BaseResponse
{
    public readonly WebhookType $webhook;

    public function __construct(array $data)
    {
        $this->webhook = new WebhookType($data);
    }
}
