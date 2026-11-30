<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\ActivityLog;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class ActivityLogType extends AbstractType
{
    use IdTrait;

    public readonly int|float|null $timestamp;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $actor;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $action;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $entity;

    /**
     * @var array<mixed>|null
     */
    public readonly ?array $context;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->timestamp = Helper::makeInteger($data['timestamp'] ?? null);
        $this->actor     = Helper::asNullableArray($data['actor'] ?? null);
        $this->action    = Helper::asNullableArray($data['action'] ?? null);
        $this->entity    = Helper::asNullableArray($data['entity'] ?? null);
        $this->context   = Helper::asNullableArray($data['context'] ?? null);
    }
}
