<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Webhook;

use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class WebhookRequestType extends AbstractType
{
    public readonly ?string $webhookId;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $requestInfo;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $responseInfo;
    public readonly ?string $errorMsg;

    public function __construct(array $data)
    {
        $this->webhookId    = Helper::asNullableString($data['webhook_id'] ?? null);
        $this->requestInfo  = Helper::asNullableArray($data['request_info'] ?? null);
        $this->responseInfo = Helper::asNullableArray($data['response_info'] ?? null);
        $this->errorMsg     = Helper::asNullableString($data['error_msg'] ?? null);
    }
}
