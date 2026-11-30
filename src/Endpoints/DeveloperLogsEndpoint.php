<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\DeveloperLogs\DeveloperLogsResponse;

/**
 * https://developers.figma.com/docs/rest-api/developer-logs-endpoints/
 */
final class DeveloperLogsEndpoint extends BaseEndpoint
{
    public function fetchDeveloperLogs(
        ?string $tokenType = null,
        ?string $token = null,
        ?string $tokenName = null,
        ?string $userEmail = null,
        ?string $ipAddress = null,
        ?string $eventSource = null,
        string $dateRange = 'last_30d',
        int $limit = 25,
        ?string $cursor = null
    ): DeveloperLogsResponse {
        $body = $this->filterParams([
            'token_type' => $tokenType,
            'token' => $token,
            'token_name' => $tokenName,
            'user_email' => $userEmail,
            'ip_address' => $ipAddress,
            'event_source' => $eventSource,
            'date_range' => $dateRange,
            'limit' => $limit,
            'cursor' => $cursor,
        ], false);
        $data = $this->client->post('developer_logs', $body);
        return DeveloperLogsResponse::build($data);
    }
}
