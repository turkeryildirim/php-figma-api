<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Enums\Webhook;

use Turker\FigmaAPI\Traits\EnumArrayTrait;

enum WebhookStatusEnum: string
{
    use EnumArrayTrait;

    case ACTIVE = 'ACTIVE';
    case PAUSED = 'PAUSED';
}
