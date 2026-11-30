<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Styles;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Style\StyleType;
use Turker\FigmaAPI\Util\Helper;

final class StyleResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;
    public readonly ?StyleType $meta;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $rawMeta    = $data['meta'] ?? null;
        $this->meta = is_array($rawMeta) && $rawMeta !== [] ? new StyleType($rawMeta) : null;
    }
}
