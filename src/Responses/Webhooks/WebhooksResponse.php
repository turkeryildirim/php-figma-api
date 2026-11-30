<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Webhooks;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Common\PaginationType;
use Turker\FigmaAPI\Types\Webhook\WebhookType;
use Turker\FigmaAPI\Util\Helper;

final class WebhooksResponse extends BaseResponse
{
    /**
     * @var WebhookType[]|null
     */
    public readonly ?array $webhooks;
    public readonly ?PaginationType $pagination;

    public function __construct(array $data)
    {
        $this->webhooks = Helper::makeArrayOfObjects($data['webhooks'] ?? null, WebhookType::class);

        $paginationData   = $data['pagination'] ?? null;
        $this->pagination = is_array($paginationData) && $paginationData !== []
            ? new PaginationType($paginationData)
            : null;
    }
}
