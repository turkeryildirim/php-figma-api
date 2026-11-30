<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\LibraryAnalytics\LibraryAnalyticsResponse;

/**
 * https://developers.figma.com/docs/rest-api/library-analytics-endpoints/
 */
final class LibraryAnalyticsEndpoint extends BaseEndpoint
{
    public function fetchComponentActions(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null,
        ?string $startDate = null,
        ?string $endDate = null
    ): LibraryAnalyticsResponse {
        return $this->fetchActions($fileKey, 'component', $cursor, $groupBy, $startDate, $endDate);
    }

    public function fetchComponentUsages(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null
    ): LibraryAnalyticsResponse {
        return $this->fetchUsages($fileKey, 'component', $cursor, $groupBy);
    }

    public function fetchStyleActions(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null,
        ?string $startDate = null,
        ?string $endDate = null
    ): LibraryAnalyticsResponse {
        return $this->fetchActions($fileKey, 'style', $cursor, $groupBy, $startDate, $endDate);
    }

    public function fetchStyleUsages(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null
    ): LibraryAnalyticsResponse {
        return $this->fetchUsages($fileKey, 'style', $cursor, $groupBy);
    }

    public function fetchVariableActions(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null,
        ?string $startDate = null,
        ?string $endDate = null
    ): LibraryAnalyticsResponse {
        return $this->fetchActions($fileKey, 'variable', $cursor, $groupBy, $startDate, $endDate);
    }

    public function fetchVariableUsages(
        string $fileKey,
        ?string $cursor = null,
        ?string $groupBy = null
    ): LibraryAnalyticsResponse {
        return $this->fetchUsages($fileKey, 'variable', $cursor, $groupBy);
    }

    private function fetchActions(
        string $fileKey,
        string $assetType,
        ?string $cursor,
        ?string $groupBy,
        ?string $startDate,
        ?string $endDate
    ): LibraryAnalyticsResponse {
        $params = $this->filterParams([
            'cursor'     => $cursor,
            'group_by'   => $groupBy,
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]);
        $data   = $this->client->get('analytics/libraries/' . $fileKey . '/' . $assetType . '/actions', $params);
        return LibraryAnalyticsResponse::build($data);
    }

    private function fetchUsages(
        string $fileKey,
        string $assetType,
        ?string $cursor,
        ?string $groupBy
    ): LibraryAnalyticsResponse {
        $params = $this->filterParams([
            'cursor'   => $cursor,
            'group_by' => $groupBy,
        ]);
        $data   = $this->client->get('analytics/libraries/' . $fileKey . '/' . $assetType . '/usages', $params);
        return LibraryAnalyticsResponse::build($data);
    }
}
