<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Components;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Common\CursorType;
use Turker\FigmaAPI\Types\Component\ComponentType;
use Turker\FigmaAPI\Util\Helper;

final class FileComponentsResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;
    public readonly ?array $meta;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);

        $meta    = null;
        $rawMeta = $data['meta'] ?? null;
        if (is_array($rawMeta) && $rawMeta !== []) {
            $rawCursor = $rawMeta['cursor'] ?? null;
            $meta      = [
                'cursor' => is_array($rawCursor) && $rawCursor !== [] ? new CursorType($rawCursor) : null,
                'components' => Helper::makeArrayOfObjects($rawMeta['components'] ?? null, ComponentType::class),
            ];
        }

        $this->meta = $meta;
    }
}
