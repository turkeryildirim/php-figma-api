<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Fixtures;

use Turker\FigmaAPI\Traits\EnumArrayTrait;

enum SampleUnitEnum
{
    use EnumArrayTrait;

    case FIRST;
    case SECOND;
}
