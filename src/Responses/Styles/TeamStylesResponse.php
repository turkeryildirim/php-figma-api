<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Styles;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Common\CursorType;
use Turker\FigmaAPI\Types\Style\StyleType;
use Turker\FigmaAPI\Util\Helper;

final class TeamStylesResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;
    /**
     * @var array{cursor: ?CursorType, styles: StyleType[]|null}|null $meta
     */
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
                'styles' => Helper::makeArrayOfObjects($rawMeta['styles'] ?? null, StyleType::class),
            ];
        }
        $this->meta = $meta;
    }
}
