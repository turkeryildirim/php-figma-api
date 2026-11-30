<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\DeveloperLogs;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\DeveloperLog\DeveloperLogType;
use Turker\FigmaAPI\Util\Helper;

final class DeveloperLogsResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;

    /**
     * @var DeveloperLogType[]|null
     */
    public readonly ?array $items;
    public readonly ?string $cursor;
    public readonly ?bool $hasMore;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $meta = Helper::asNullableArray($data['meta'] ?? null);

        $this->items   = Helper::makeArrayOfObjects(
            is_array($meta) ? ($meta['items'] ?? null) : null,
            DeveloperLogType::class
        );
        $this->cursor  = is_array($meta) ? Helper::asNullableString($meta['cursor'] ?? null) : null;
        $this->hasMore = is_array($meta) ? Helper::makeBoolean($meta['has_more'] ?? null) : null;
    }
}
