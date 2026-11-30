<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\AiUsage;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\AiUsage\AiUsageDailyRowType;
use Turker\FigmaAPI\Util\Helper;

final class AiUsageDailyResponse extends BaseResponse
{
    /**
     * @var AiUsageDailyRowType[]|null
     */
    public readonly ?array $rows;
    public readonly ?string $nextCursor;
    public readonly ?bool $hasNextPage;

    public function __construct(array $data)
    {
        $this->rows        = Helper::makeArrayOfObjects($data['rows'] ?? null, AiUsageDailyRowType::class);
        $this->nextCursor  = Helper::asNullableString($data['next_cursor'] ?? null);
        $this->hasNextPage = Helper::makeBoolean($data['has_next_page'] ?? null);
    }
}
