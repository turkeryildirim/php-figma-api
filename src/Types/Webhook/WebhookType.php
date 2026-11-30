<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Webhook;

use Turker\FigmaAPI\Enums\Webhook\WebhookEventEnum;
use Turker\FigmaAPI\Enums\Webhook\WebhookStatusEnum;
use Turker\FigmaAPI\Traits\DescriptionTrait;
use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class WebhookType extends AbstractType
{
    use IdTrait;
    use DescriptionTrait;

    public readonly ?string $eventType;
    public readonly ?string $teamId;
    public readonly ?string $context;
    public readonly ?string $contextId;
    public readonly ?string $planApiId;
    public readonly ?string $status;
    public readonly ?string $clientId;
    public readonly ?string $passcode;
    public readonly ?string $endpoint;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->eventType = Helper::makeFromEnum(
            Helper::asNullableString($data['event_type'] ?? null),
            WebhookEventEnum::class
        );
        $this->teamId    = Helper::asNullableString($data['team_id'] ?? null);
        $this->context   = Helper::asNullableString($data['context'] ?? null);
        $this->contextId = Helper::asNullableString($data['context_id'] ?? null);
        $this->planApiId = Helper::asNullableString($data['plan_api_id'] ?? null);
        $this->status    = Helper::makeFromEnum(
            Helper::asNullableString($data['status'] ?? null),
            WebhookStatusEnum::class
        );
        $this->clientId  = Helper::asNullableString($data['client_id'] ?? null);
        $this->passcode  = Helper::asNullableString($data['passcode'] ?? null);
        $this->endpoint  = Helper::asNullableString($data['endpoint'] ?? null);
    }
}
