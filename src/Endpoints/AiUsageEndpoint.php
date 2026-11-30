<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\AiUsage\AiUsageDailyResponse;

/**
 * https://developers.figma.com/docs/rest-api/ai-usage-endpoints/
 */
final class AiUsageEndpoint extends BaseEndpoint
{
    public function fetchDailyUsage(
        string $startDate,
        string $endDate,
        ?string $userEmail = null,
        ?int $limit = null,
        ?string $cursor = null
    ): AiUsageDailyResponse {
        $params = $this->filterParams([
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'user_email' => $userEmail,
            'limit'      => $limit,
            'cursor'     => $cursor,
        ]);
        $data   = $this->client->get('ai_usage/daily', $params);
        return AiUsageDailyResponse::build($data);
    }
}
