<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\DeveloperLog;

use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class DeveloperLogType extends AbstractType
{
    public readonly ?string $uuid;
    public readonly ?string $timestamp;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $action;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $actor;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $resource;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $context;

    public function __construct(array $data)
    {
        $this->uuid      = Helper::asNullableString($data['uuid'] ?? null);
        $this->timestamp = Helper::asNullableString($data['timestamp'] ?? null);
        $this->action    = Helper::asNullableArray($data['action'] ?? null);
        $this->actor     = Helper::asNullableArray($data['actor'] ?? null);
        $this->resource  = Helper::asNullableArray($data['resource'] ?? null);
        $this->context   = Helper::asNullableArray($data['context'] ?? null);
    }
}
