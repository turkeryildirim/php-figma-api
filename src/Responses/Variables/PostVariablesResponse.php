<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Variables;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class PostVariablesResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;

    /**
     * @var array<string>|null
     */
    public readonly ?array $tempIdToRealId;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $meta                 = Helper::asNullableArray($data['meta'] ?? null);
        $this->tempIdToRealId = Helper::asNullableStringArray(
            is_array($meta) ? ($meta['tempIdToRealId'] ?? null) : null
        );
    }
}
