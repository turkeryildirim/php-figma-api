<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\DevResources;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class DeleteDevResourceResponse extends BaseResponse
{
    public readonly ?bool $status;

    public function __construct(array $data)
    {
        $error        = Helper::makeBoolean($data['error'] ?? null);
        $this->status = $error === null ? true : !$error;
    }
}
