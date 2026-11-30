<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Comment;

use Turker\FigmaAPI\Traits\CreatedAtTrait;
use Turker\FigmaAPI\Traits\FileKeyTrait;
use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\ReactionsTrait;
use Turker\FigmaAPI\Traits\UserTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\Common\VectorType;
use Turker\FigmaAPI\Util\Helper;

class CommentType extends AbstractType
{
    use IdTrait;
    use FileKeyTrait;
    use UserTrait;
    use CreatedAtTrait;
    use ReactionsTrait;

    public readonly ?string $uuid;
    public readonly ?string $message;
    public readonly int|float|null $orderId;
    public readonly ?string $parentId;
    public readonly ?string $resolvedAt;
    public readonly VectorType|FrameOffsetType|RegionType|FrameOffsetRegionType $clientMeta;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->resolvedAt = Helper::asNullableString($data['resolved_at'] ?? null);
        $this->uuid       = Helper::asNullableString($data['uuid'] ?? null);
        $this->message    = Helper::asNullableString($data['message'] ?? null);
        $this->orderId    = Helper::makeInteger($data['order_id'] ?? null, 0);
        $this->parentId   = Helper::asNullableString($data['parent_id'] ?? null);
        $meta             = new ClientMetaType(Helper::asArray($data['client_meta'] ?? null));
        $this->clientMeta = $meta();
    }
}
