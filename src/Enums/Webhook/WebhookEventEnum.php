<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Enums\Webhook;

use Turker\FigmaAPI\Traits\EnumArrayTrait;

enum WebhookEventEnum: string
{
    use EnumArrayTrait;

    case PING                   = 'PING';
    case FILE_UPDATE            = 'FILE_UPDATE';
    case FILE_VERSION_UPDATE    = 'FILE_VERSION_UPDATE';
    case FILE_DELETE            = 'FILE_DELETE';
    case LIBRARY_PUBLISH        = 'LIBRARY_PUBLISH';
    case FILE_COMMENT           = 'FILE_COMMENT';
    case DEV_MODE_STATUS_UPDATE = 'DEV_MODE_STATUS_UPDATE';
}
