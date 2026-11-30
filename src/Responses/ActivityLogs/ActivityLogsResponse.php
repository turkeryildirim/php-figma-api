<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\ActivityLogs;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\ActivityLog\ActivityLogType;
use Turker\FigmaAPI\Util\Helper;

final class ActivityLogsResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;

    /**
     * @var ActivityLogType[]|null
     */
    public readonly ?array $activityLogs;
    public readonly ?string $cursor;
    public readonly ?bool $nextPage;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $meta = Helper::asNullableArray($data['meta'] ?? null);

        $this->activityLogs = Helper::makeArrayOfObjects(
            is_array($meta) ? ($meta['activity_logs'] ?? null) : null,
            ActivityLogType::class
        );
        $this->cursor       = is_array($meta) ? Helper::asNullableString($meta['cursor'] ?? null) : null;
        $this->nextPage     = is_array($meta) ? Helper::makeBoolean($meta['next_page'] ?? null) : null;
    }
}
