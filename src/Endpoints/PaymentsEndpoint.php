<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\Payments\PaymentsResponse;

/**
 * https://developers.figma.com/docs/rest-api/payments-endpoints/
 */
final class PaymentsEndpoint extends BaseEndpoint
{
    public function fetchPayments(
        ?string $pluginPaymentToken = null,
        ?string $userId = null,
        ?string $communityFileId = null,
        ?string $pluginId = null,
        ?string $widgetId = null
    ): PaymentsResponse {
        $params = $this->filterParams([
            'plugin_payment_token' => $pluginPaymentToken,
            'user_id' => $userId,
            'community_file_id' => $communityFileId,
            'plugin_id' => $pluginId,
            'widget_id' => $widgetId,
        ]);
        $data   = $this->client->get('payments', $params);
        return PaymentsResponse::build($data);
    }
}
