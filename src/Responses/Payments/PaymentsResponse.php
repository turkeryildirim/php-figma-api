<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\Payments;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Types\Payment\PaymentInformationType;
use Turker\FigmaAPI\Util\Helper;

final class PaymentsResponse extends BaseResponse
{
    public readonly int|float|null $status;
    public readonly ?bool $error;
    public readonly ?PaymentInformationType $meta;

    public function __construct(array $data)
    {
        $this->status = Helper::makeInteger($data['status'] ?? null);
        $this->error  = Helper::makeBoolean($data['error'] ?? null);
        $this->meta   = Helper::makeObject($data['meta'] ?? null, PaymentInformationType::class);
    }
}
