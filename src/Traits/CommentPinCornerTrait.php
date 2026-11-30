<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Enums\Comment\CommentPinCornerEnum;
use Turker\FigmaAPI\Util\Helper;

trait CommentPinCornerTrait
{
    public readonly ?string $commentPinCorner;
    final protected function __commentPinCorner(array $data): void
    {
        $this->commentPinCorner = Helper::makeFromEnum(Helper::asNullableString($data['comment_pin_corner'] ?? null), CommentPinCornerEnum::class);
    }
}
