<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\ActivityLogs\ActivityLogsResponse;

/**
 * https://developers.figma.com/docs/rest-api/activity-logs-endpoints/
 */
final class ActivityLogsEndpoint extends BaseEndpoint
{
    /**
     * @param string|array<string>|null $events
     */
    public function fetchActivityLogs(
        string|array|null $events = null,
        ?int $startTime = null,
        ?int $endTime = null,
        ?int $limit = null,
        ?string $order = null,
        ?string $cursor = null
    ): ActivityLogsResponse {
        $params = $this->filterParams([
            'events'     => $this->joinList($events),
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'limit'      => $limit,
            'order'      => $order,
            'cursor'     => $cursor,
        ]);
        $data   = $this->client->get('activity_logs', $params);
        return ActivityLogsResponse::build($data);
    }
}
