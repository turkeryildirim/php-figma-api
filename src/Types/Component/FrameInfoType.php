<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Component;

use Turker\FigmaAPI\Traits\BackgroundColorTrait;
use Turker\FigmaAPI\Traits\NameTrait;
use Turker\FigmaAPI\Traits\NodeIdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class FrameInfoType extends AbstractType
{
    use NodeIdTrait;
    use NameTrait;
    use BackgroundColorTrait;

    public readonly ?string $pageId;
    public readonly ?string $pageName;
    public readonly ?string $containingComponentSet;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->pageId                 = Helper::asNullableString($data['page_id'] ?? $data['pageId'] ?? null);
        $this->pageName               = Helper::asNullableString($data['page_name'] ?? $data['pageName'] ?? null);
        $this->containingComponentSet = Helper::asNullableString($data['containing_component_set'] ?? null);
    }
}
