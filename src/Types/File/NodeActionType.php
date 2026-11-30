<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Traits\DestinationIdTrait;
use Turker\FigmaAPI\Traits\TypeTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\Common\VectorType;
use Turker\FigmaAPI\Util\Helper;

class NodeActionType extends AbstractType
{
    use TypeTrait;
    use DestinationIdTrait;

    public readonly ?NavigationType $navigation;
    public readonly SimpleTransitionType|DirectionalTransitionType|null $transition;
    public readonly ?bool $preserveScrollPosition;
    public readonly ?VectorType $overlayRelativePosition;
    public readonly ?bool $resetVideoPosition;
    public readonly ?bool $resetScrollPosition;
    public readonly ?bool $resetInteractiveComponents;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->resetInteractiveComponents = Helper::makeBoolean($data['resetInteractiveComponents'] ?? null, false);
        $this->resetScrollPosition        = Helper::makeBoolean($data['resetScrollPosition'] ?? null, false);
        $this->resetVideoPosition         = Helper::makeBoolean($data['resetVideoPosition'] ?? null, false);
        $this->preserveScrollPosition     = Helper::makeBoolean($data['preserveScrollPosition'] ?? null, false);

        $this->overlayRelativePosition = Helper::makeObject(
            $data['overlayRelativePosition'] ?? null,
            VectorType::class
        );

        $this->navigation = Helper::makeObject(
            $data['navigation'] ?? null,
            NavigationType::class
        );

        $rawTransition    = $data['transition'] ?? null;
        $hasDirection     = is_array($rawTransition)
            && isset($rawTransition['direction'])
            && !in_array($rawTransition['direction'], [null, false, '', '0', 0, 0.0, []], true);
        $this->transition = $hasDirection
            ? Helper::makeObject($rawTransition, DirectionalTransitionType::class)
            : Helper::makeObject($rawTransition, SimpleTransitionType::class);
    }
}
