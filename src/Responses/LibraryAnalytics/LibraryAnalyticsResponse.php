<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\LibraryAnalytics;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class LibraryAnalyticsResponse extends BaseResponse
{
    /**
     * @var array<mixed>|null
     */
    public readonly ?array $rows;
    public readonly ?bool $nextPage;
    public readonly ?string $cursor;

    public function __construct(array $data)
    {
        $this->rows     = Helper::asNullableArray($data['rows'] ?? null);
        $this->nextPage = Helper::makeBoolean($data['next_page'] ?? null);
        $this->cursor   = Helper::asNullableString($data['cursor'] ?? null);
    }
}
