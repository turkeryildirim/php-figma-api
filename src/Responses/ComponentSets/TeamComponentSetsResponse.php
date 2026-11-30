<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\ComponentSets;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Common\CursorType;
use Turker\FigmaAPI\Types\ComponentSet\ComponentSetType;
use Turker\FigmaAPI\Util\Helper;

final class TeamComponentSetsResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;
    /**
     * @var array{cursor: ?CursorType, componentSets: ComponentSetType[]|null}|null $meta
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
                'componentSets' => Helper::makeArrayOfObjects($rawMeta['component_sets'] ?? null, ComponentSetType::class),
            ];
        }

        $this->meta = $meta;
    }
}
