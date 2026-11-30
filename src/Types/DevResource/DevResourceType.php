<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\DevResource;

use Turker\FigmaAPI\Traits\FileKeyTrait;
use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\NodeIdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class DevResourceType extends AbstractType
{
    use IdTrait;
    use NameTrait;
    use FileKeyTrait;
    use NodeIdTrait;

    public readonly ?string $url;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->url = Helper::asNullableString($data['url'] ?? null);
    }
}
