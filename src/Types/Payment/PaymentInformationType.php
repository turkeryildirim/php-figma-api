<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\Payment;

use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class PaymentInformationType extends AbstractType
{
    public readonly ?string $userId;
    public readonly ?string $resourceId;
    public readonly ?string $resourceType;
    public readonly ?string $paymentStatus;
    public readonly ?string $dateOfPurchase;

    public function __construct(array $data)
    {
        $this->userId       = Helper::asNullableString($data['user_id'] ?? null);
        $this->resourceId   = Helper::asNullableString($data['resource_id'] ?? null);
        $this->resourceType = Helper::asNullableString($data['resource_type'] ?? null);

        $statusData          = Helper::asNullableArray($data['payment_status'] ?? null);
        $this->paymentStatus = is_array($statusData)
            ? Helper::asNullableString($statusData['type'] ?? null)
            : null;

        $this->dateOfPurchase = Helper::asNullableString($data['date_of_purchase'] ?? null);
    }
}
