<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\User;

use Turker\FigmaAPI\Traits\IdTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class UserType extends AbstractType
{
    use IdTrait;

    public readonly ?string $handle;
    public readonly ?string $email;
    public readonly ?string $imgUrl;

    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->imgUrl = Helper::asNullableString($data['img_url'] ?? null);
        $this->email  = Helper::asNullableString($data['email'] ?? null);
        $this->handle = Helper::asNullableString($data['handle'] ?? null);
    }
}
