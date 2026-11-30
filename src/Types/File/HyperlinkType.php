<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Enums\File\HyperlinkTypeEnum;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class HyperlinkType extends AbstractType
{
    public readonly ?string $type;
    public readonly ?string $url;
    public readonly ?string $nodeID;

    public function __construct(array $data)
    {
        $this->type   = Helper::makeFromEnum(
            Helper::asNullableString($data['type'] ?? null),
            HyperlinkTypeEnum::class
        );
        $this->url    = Helper::asNullableString($data['url'] ?? null);
        $this->nodeID = Helper::asNullableString($data['nodeID'] ?? $data['nodeId'] ?? null);
    }
}
